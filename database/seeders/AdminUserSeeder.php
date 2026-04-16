<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->updateOrInsert(
            ['name' => 'admin'],
            ['name' => 'admin']
        );

        DB::table('users')->updateOrInsert(
            ['email' => 'admin@genaan.com'],
            [
                'first_name' => 'Admin',
                'last_name' => 'Genaan',
                'password' => Hash::make('Admin@123456'),
                'provider' => 'email',
            ]
        );

        $adminRoleId = DB::table('roles')->where('name', 'admin')->value('id');
        $adminUserId = DB::table('users')->where('email', 'admin@genaan.com')->value('id');

        if ($adminRoleId && $adminUserId) {
            DB::table('user_roles')->updateOrInsert(
                [
                    'user_id' => $adminUserId,
                    'role_id' => $adminRoleId,
                ],
                [
                    'user_id' => $adminUserId,
                    'role_id' => $adminRoleId,
                ]
            );
        }
    }
}
