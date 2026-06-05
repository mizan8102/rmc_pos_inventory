<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
        DB::table('roles')->insertOrIgnore([
            ['id' => 1, 'name' => 'superadmin'],
            ['id' => 2, 'name' => 'user'],
        ]);

        DB::table('users')->updateOrInsert(
            ['email' => 'superadmin@admin.com'],
            [
                'name'     => 'Super Admin',
                'role_id'  => 1,
                'password' => Hash::make('Admin@1234'),
            ]
        );
    }
}
