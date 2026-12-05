<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add missing columns if they do not exist yet
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role', 32)
                    ->default('customer')
                    ->index()
                    ->after('email');
            }

            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 20)
                    ->nullable()
                    ->after('role');
            }

            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')
                    ->default(true)
                    ->after('phone');
            }
        });

        // 2. Make email nullable so mobile-only customers/riders can register without an email
        Schema::table('users', function (Blueprint $table) {
            $table->string('email', 150)->nullable()->change();
        });

        // 3. Normalize existing emails and phones so unique index creation does not fail on casing/whitespace
        DB::table('users')
            ->select(['id', 'email', 'phone'])
            ->orderBy('id')
            ->chunkById(200, function ($users) {
                foreach ($users as $user) {
                    $normalizedEmail = $user->email !== null
                        ? (strtolower(trim($user->email)) ?: null)
                        : null;

                    $normalizedPhone = null;
                    if ($user->phone !== null) {
                        $digits = preg_replace('/[^\d]/', '', trim($user->phone)) ?? '';
                        if ($digits !== '') {
                            $normalizedPhone = strlen($digits) === 10 ? '91' . $digits : $digits;
                        }
                    }

                    if ($normalizedEmail !== $user->email || $normalizedPhone !== $user->phone) {
                        DB::table('users')
                            ->where('id', $user->id)
                            ->update([
                                'email' => $normalizedEmail,
                                'phone' => $normalizedPhone,
                            ]);
                    }
                }
            });

        // 4. Add unique constraints on both email and phone
        // (In MySQL, UNIQUE indexes allow multiple NULL values while blocking duplicate non-null emails/phones)
        Schema::table('users', function (Blueprint $table) {
            if (! $this->hasIndex('users', 'users_email_unique')) {
                $table->unique('email', 'users_email_unique');
            }

            if (! $this->hasIndex('users', 'users_phone_unique')) {
                $table->unique('phone', 'users_phone_unique');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if ($this->hasIndex('users', 'users_phone_unique')) {
                $table->dropUnique('users_phone_unique');
            }

            $columnsToDrop = array_filter(
                ['role', 'phone', 'is_active'],
                fn (string $column) => Schema::hasColumn('users', $column)
            );

            if (! empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }

    private function hasIndex(string $table, string $indexName): bool
    {
        return collect(Schema::getIndexes($table))
            ->contains(fn (array $index) => $index['name'] === $indexName);
    }
};