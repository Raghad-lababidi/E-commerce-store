<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'username'       => 'admin',
                'password'       => Hash::make('admin123'),
                'account_status' => 'active',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'username'       => 'hr_manager',
                'password'       => Hash::make('hr123'),
                'account_status' => 'active',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'username'       => 'hr_employee',
                'password'       => Hash::make('emp123'),
                'account_status' => 'active',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'username'       => 'marketing_manager',
                'password'       => Hash::make('mkt123'),
                'account_status' => 'active',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'username'       => 'marketing_employee',
                'password'       => Hash::make('mkt456'),
                'account_status' => 'active',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'username'       => 'test_user',
                'password'       => Hash::make('test123'),
                'account_status' => 'inactive',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);
    }
}
