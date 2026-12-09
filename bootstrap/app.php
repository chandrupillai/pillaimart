<?php

use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\Routing\Exception\RouteNotFoundException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
        ]);

        $middleware->redirectGuestsTo(fn (Request $request) => '/');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $resolvePageName = static function (Request $request): string {
            return $request->header('X-Page-Name')
                ?: ($request->route()?->getName() ?: ($request->path() ?: '/'));
        };

        $formatApiError = static function (
            int $statusCode,
            string $errorCode,
            string $message,
            string $pageName,
            string $referenceId,
            array $fieldErrors = []
        ): array {
            $payload = [
                'success' => false,
                'status' => $statusCode,
                'code' => $errorCode,
                'message' => $message,
                'meta' => [
                    'page' => $pageName,
                    'reference' => $referenceId,
                    'timestamp' => now()->toIso8601String(),
                ],
            ];

            if ($fieldErrors) {
                $payload['errors'] = $fieldErrors;
            }

            return $payload;
        };

        // Builds the data shared by every error page.
        $viewData = static function (
            string $title,
            int $statusCode,
            string $errorCode,
            string $pageName,
            string $message,
            string $referenceId,
            array $fieldErrors = [],
            ?Throwable $e = null
        ): array {
            $details = [
                'Error Code' => $errorCode,
                'HTTP Status' => (string) $statusCode,
                'Page' => $pageName,
                'Reference ID' => $referenceId,
                'Time' => now()->format('d M Y, h:i:s A T'),
            ];

            // Technical details only when APP_DEBUG=true
            if ($e && app()->hasDebugModeEnabled()) {
                $details['Exception'] = class_basename($e);
                $details['Location'] = str_replace(base_path().DIRECTORY_SEPARATOR, '', $e->getFile()).':'.$e->getLine();
            }

            return [
                'title' => $title,
                'errorCode' => $errorCode,
                'pageName' => $pageName,
                'statusCode' => $statusCode,
                'message' => $message,
                'details' => $details,
                'fieldErrors' => $fieldErrors,
                'referenceId' => $referenceId,
                'logoUrl' => asset('images/pillai-mart-logo.png'),
                'tagline' => 'Quality and Healthy',
            ];
        };

        // 1) Not signed in
        $exceptions->render(function (AuthenticationException $e, Request $request) use ($resolvePageName, $formatApiError, $viewData) {
            $pageName = $resolvePageName($request);
            $ref = Str::upper(Str::random(8));
            $message = 'Please sign in to access this Pillai Mart page.';

            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(
                    $formatApiError(401, 'PM_AUTH_401', 'Please sign in to access Pillai Mart.', $pageName, $ref),
                    401
                );
            }

            return response()->view('errors.custom', $viewData(
                'Authentication Required', 401, 'PM_AUTH_401', $pageName, $message, $ref
            ), 401);
        });

        // 2) Validation errors (shown as a Field / Problem table for JSON + kept as redirect-back for forms)
        $exceptions->render(function (ValidationException $e, Request $request) use ($resolvePageName, $formatApiError) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(
                    $formatApiError(
                        422,
                        'PM_VALIDATION_422',
                        'Some fields need your attention.',
                        $resolvePageName($request),
                        Str::upper(Str::random(8)),
                        $e->errors()
                    ),
                    422
                );
            }

            return null; // normal forms: Laravel redirects back with $errors
        });

        // 3) Everything else
        $exceptions->render(function (Throwable $e, Request $request) use ($resolvePageName, $formatApiError, $viewData) {
            if ($e instanceof AuthenticationException || $e instanceof ValidationException) {
                return null;
            }

            $statusCode = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500;
            $pageName = $resolvePageName($request);
            $ref = Str::upper(Str::random(8));

            $errorCode = match (true) {
                $e instanceof RouteNotFoundException => 'PM_ROUTE_404',
                $statusCode === 403 => 'PM_ROLE_403',
                $statusCode === 404 => 'PM_NOT_FOUND_404',
                $statusCode === 419 => 'PM_CSRF_419',
                $statusCode === 422 => 'PM_VALIDATION_422',
                default => 'PM_SYS_'.$statusCode,
            };

            $title = match ($statusCode) {
                403 => 'Access Denied',
                404 => 'Page Not Found',
                419 => 'Session Expired',
                429 => 'Too Many Requests',
                503 => 'Service Unavailable',
                default => 'Application Error',
            };

            $userMessage = match (true) {
                $e instanceof RouteNotFoundException => 'A requested or referenced route is not defined.',
                app()->hasDebugModeEnabled() => $e->getMessage() ?: 'No message provided.',
                $statusCode === 403 => 'You do not have permission to view this page.',
                $statusCode === 404 => 'The page you are looking for could not be found.',
                $statusCode === 419 => 'Your session has expired. Please refresh the page and try again.',
                default => 'Unable to process your request on Pillai Mart. Please quote the reference ID below.',
            };

            // Keep the reference ID searchable in storage/logs
            if ($statusCode >= 500) {
                report($e);
                logger()->error("Error reference {$ref}", ['code' => $errorCode, 'page' => $pageName]);
            }

            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(
                    $formatApiError($statusCode, $errorCode, $userMessage, $pageName, $ref),
                    $statusCode
                );
            }

            return response()->view('errors.custom', $viewData(
                $title, $statusCode, $errorCode, $pageName, $userMessage, $ref, [], $e
            ), $statusCode);
        });
    })->create();