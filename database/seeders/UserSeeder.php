<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // AKUN ADMIN
        User::updateOrCreate(
            ['email' => 'admin@kursusku.com'],
            [
                'name' => 'Admin KursusKu',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
            ]
        );

        // AKUN OPERATOR
        User::updateOrCreate(
            ['email' => 'operator@kursusku.com'],
            [
                'name' => 'Operator KursusKu',
                'password' => Hash::make('operator12345'),
                'role' => 'operator',
            ]
        );
    }
}