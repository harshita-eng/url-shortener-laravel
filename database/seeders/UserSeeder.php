<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'company_id' => '0',
            'name' => 'super admin',
            'email' => 'super_admin@gmail.com',
            'password' => Hash::make('Superadmin@123'),
            'user_roles' => '1',
        ]);
    }
}
