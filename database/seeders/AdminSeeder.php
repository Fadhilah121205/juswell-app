<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');

        if (!$password) {
            throw new \RuntimeException('ADMIN_PASSWORD belum diatur.');
        }

        User::updateOrCreate(
            ['email' => 'fadhilah1205@gmail.com'],
            [
                'name' => 'Admin Juswell',
                'password' => Hash::make($password),
                'is_admin' => true,
            ]
        );
    }
}