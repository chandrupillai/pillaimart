<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add missing columns and ensure fcm_token is TEXT nullable
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')
                    ->default(true)
                    ->after('role');
            }

            if (Schema::hasColumn('users', 'fcm_token')) {
                $table->text('fcm_token')->nullable()->change();
            } else {
                $table->text('fcm_token')->nullable()->after('remember_token');
            }

            // Ensure role index exists for fast role-based filtering
            if (! Schema::hasIndex('users', ['role'])) {
                $table->index('role', 'users_role_index');
            }
        });

        // 2. Normalize existing phone & email values before adding UNIQUE constraints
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

        // 3. Drop any existing non-unique indexes on phone/email, then enforce UNIQUE on both
        $this->dropNonUniqueIndexesForColumn('users', 'phone');
        $this->dropNonUniqueIndexesForColumn('users', 'email');

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasIndex('users', ['phone'], 'unique')) {
                $table->unique('phone', 'users_phone_unique');
            }

            if (! Schema::hasIndex('users', ['email'], 'unique')) {
                $table->unique('email', 'users_email_unique');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasIndex('users', ['phone'], 'unique')) {
                $table->dropUnique('users_phone_unique');
            }

            if (Schema::hasIndex('users', ['email'], 'unique')) {
                $table->dropUnique('users_email_unique');
            }

            if (Schema::hasIndex('users', ['role'])) {
                $table->dropIndex('users_role_index');
            }

            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });

        // Restore standard non-unique indexes as in your original schema
        Schema::table('users', function (Blueprint $table) {
            $table->index('phone', 'users_phone_index');
            $table->index('email', 'users_email_index');
        });
    }

    private function dropNonUniqueIndexesForColumn(string $table, string $column): void
    {
        $indexes = Schema::getIndexes($table);

        foreach ($indexes as $index) {
            if (
                ! $index['primary'] &&
                ! $index['unique'] &&
                $index['columns'] === [$column]
            ) {
                Schema::table($table, function (Blueprint $tableBlueprint) use ($index) {
                    $tableBlueprint->dropIndex($index['name']);
                });
            }
        }
    }
};