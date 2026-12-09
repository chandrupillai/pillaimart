<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use App\Models\OtpCode;
use Illuminate\Support\Facades\Log;
class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $request->merge([
            'email' => User::normalizeEmail($request->input('email')),
            'phone' => User::normalizePhone($request->input('phone')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150', 'required_without:phone', Rule::unique('users', 'email')],
            'phone' => ['nullable', 'string', 'min:10', 'max:20', 'required_without:email', Rule::unique('users', 'phone')],
            'password' => ['required', 'confirmed', Password::min(8)],
            'device_name' => ['nullable', 'string', 'max:120'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'role' => 'customer',
            'is_active' => true,
        ]);

        $deviceName = $validated['device_name'] ?? ($request->header('User-Agent') ?? 'client');
        $token = $user->createToken($deviceName, ['role:customer'])->plainTextToken;

        return response()->json([
            'message' => 'Registration successful.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->formatUser($user),
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:120'],
        ]);

        $rawLogin = trim($validated['login']);
        $normalizedEmail = User::normalizeEmail($rawLogin);
        $normalizedPhone = User::normalizePhone($rawLogin);

        $user = User::query()
            ->where(function ($query) use ($normalizedEmail, $normalizedPhone, $rawLogin) {
                if ($normalizedEmail && str_contains($rawLogin, '@')) {
                    $query->where('email', $normalizedEmail);
                }

                if ($normalizedPhone) {
                    $query->orWhere('phone', $normalizedPhone);
                }
            })
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'login' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (! $user->is_active) {
            return response()->json([
                'message' => 'Your account is deactivated.',
            ], 403);
        }

        $deviceName = $validated['device_name'] ?? ($request->header('User-Agent') ?? 'client');
        $token = $user->createToken($deviceName, ['role:' . $user->role])->plainTextToken;

        return response()->json([
            'message' => 'Login successful.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->formatUser($user),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $this->formatUser($request->user()),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }

    public function logoutAll(Request $request): JsonResponse
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Logged out from all devices.',
        ]);
    }

    public function updateFcmToken(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'fcm_token' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = $request->user();
        $user->update([
            'fcm_token' => $validated['fcm_token'] ?? null,
        ]);

        return response()->json([
            'message' => 'FCM token updated.',
            'fcm_token' => $user->fcm_token,
        ]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();

        $request->merge([
            'email' => $request->has('email')
                ? User::normalizeEmail($request->input('email'))
                : $user->email,
            'phone' => $request->has('phone')
                ? User::normalizePhone($request->input('phone'))
                : $user->phone,
        ]);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => [
                'nullable',
                'string',
                'min:10',
                'max:15',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
        ]);

        if (empty($validated['email']) && empty($validated['phone'])) {
            return response()->json([
                'message' => 'Either email or phone must remain set.',
            ], 422);
        }

        $user->update($validated);

        return response()->json([
            'message' => 'Profile updated.',
            'user' => $this->formatUser($user),
        ]);
    }

    private function formatUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->role,
            'is_active' => $user->is_active,
            'fcm_token' => $user->fcm_token,
        ];
    }

    public function sendOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string'],
        ]);

        $rawLogin = trim($validated['login']);
        $isEmail = str_contains($rawLogin, '@');
        $identifier = $isEmail
            ? User::normalizeEmail($rawLogin)
            : User::normalizePhone($rawLogin);

        if (! $identifier) {
            return response()->json([
                'message' => 'Enter a valid phone number or email address.',
                'error_code' => 'PM_OTP_INVALID_LOGIN',
            ], 422);
        }

        $user = User::query()
            ->when($isEmail, fn ($q) => $q->where('email', $identifier))
            ->when(! $isEmail, fn ($q) => $q->where('phone', $identifier))
            ->first();

        if (! $user) {
            return response()->json([
                'message' => 'No Pillai Mart account found for this phone or email.',
                'error_code' => 'PM_OTP_USER_NOT_FOUND',
            ], 404);
        }

        if (! $user->is_active) {
            return response()->json([
                'message' => 'Your account is deactivated.',
                'error_code' => 'PM_AUTH_INACTIVE',
            ], 403);
        }

        $otp = (string) random_int(100000, 999999);
        $expiresAt = now()->addMinutes(5);

        OtpCode::where('identifier', $identifier)
            ->whereNull('verified_at')
            ->delete();

        OtpCode::create([
            'identifier' => $identifier,
            'channel' => $isEmail ? 'email' : 'sms',
            'otp_hash' => Hash::make($otp),
            'attempts' => 0,
            'expires_at' => $expiresAt,
        ]);

        // Hook your SMS gateway (MSG91/Twilio/Fast2SMS) or Mail::to($user->email) here
        if (app()->environment('local')) {
            Log::info("Pillai Mart OTP for {$identifier}: {$otp}");
        }

        return response()->json([
            'message' => 'OTP sent successfully.',
            'channel' => $isEmail ? 'email' : 'sms',
            'expires_in_seconds' => 300,
            'debug_otp' => app()->environment('local') ? $otp : null,
        ]);
    }

    public function verifyOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string'],
            'otp' => ['required', 'digits:6'],
            'device_name' => ['nullable', 'string', 'max:120'],
        ]);

        $rawLogin = trim($validated['login']);
        $isEmail = str_contains($rawLogin, '@');
        $identifier = $isEmail
            ? User::normalizeEmail($rawLogin)
            : User::normalizePhone($rawLogin);

        $record = OtpCode::query()
            ->where('identifier', $identifier)
            ->whereNull('verified_at')
            ->latest('id')
            ->first();

        if (! $record || now()->greaterThan($record->expires_at)) {
            return response()->json([
                'message' => 'OTP is invalid or has expired.',
                'error_code' => 'PM_OTP_EXPIRED',
            ], 422);
        }

        if ($record->attempts >= 5) {
            return response()->json([
                'message' => 'Too many invalid OTP attempts. Request a new OTP.',
                'error_code' => 'PM_OTP_MAX_ATTEMPTS',
            ], 429);
        }

        if (! Hash::check($validated['otp'], $record->otp_hash)) {
            $record->increment('attempts');

            return response()->json([
                'message' => 'Invalid OTP code.',
                'error_code' => 'PM_OTP_INVALID',
            ], 422);
        }

        $user = User::query()
            ->when($isEmail, fn ($q) => $q->where('email', $identifier))
            ->when(! $isEmail, fn ($q) => $q->where('phone', $identifier))
            ->first();

        if (! $user || ! $user->is_active) {
            return response()->json([
                'message' => 'Account is not available for login.',
                'error_code' => 'PM_AUTH_FORBIDDEN',
            ], 403);
        }

        $record->update(['verified_at' => now()]);

        $deviceName = $validated['device_name'] ?? ($request->header('User-Agent') ?? 'client');
        $token = $user->createToken($deviceName, ['role:' . $user->role])->plainTextToken;

        return response()->json([
            'message' => 'OTP login successful.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->formatUser($user),
        ]);
    }

}