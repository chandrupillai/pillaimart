<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PillaiMartUsersSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('PillaiMart@123');

        $users = [
            [
                'name' => 'Pillai Mart Admin',
                'email' => 'admin@pillaimart.com',
                'phone' => '919000000001',
                'role' => 'admin',
                'is_active' => true,
            ],
            [
                'name' => 'Branch Manager',
                'email' => 'manager@pillaimart.com',
                'phone' => '919000000002',
                'role' => 'manager',
                'is_active' => true,
            ],
            [
                'name' => 'Store Staff',
                'email' => 'staff@pillaimart.com',
                'phone' => '919000000003',
                'role' => 'staff',
                'is_active' => true,
            ],
            [
                'name' => 'Delivery Rider',
                'email' => 'rider@pillaimart.com',
                'phone' => '919000000004',
                'role' => 'rider',
                'is_active' => true,
            ],
            [
                'name' => 'Sample Customer',
                'email' => 'customer@pillaimart.com',
                'phone' => '919000000005',
                'role' => 'customer',
                'is_active' => true,
            ],
        ];

        foreach ($users as $data) {
            $email = User::normalizeEmail($data['email']);
            $phone = User::normalizePhone($data['phone']);

            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $data['name'],
                    'phone' => $phone,
                    'password' => $password,
                    'role' => $data['role'],
                    'is_active' => $data['is_active'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}