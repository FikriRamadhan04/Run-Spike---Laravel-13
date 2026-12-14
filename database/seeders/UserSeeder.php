<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@runspike.com'],
            [
                'name'     => 'Admin RunSpike',
                'password' => Hash::make(env('ADMIN_PASSWORD') ?: 'admin123'),
            ]
        );
    }
}