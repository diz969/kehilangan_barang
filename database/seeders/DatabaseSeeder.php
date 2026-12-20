<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            return;
        }

        $accounts = [
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'role' => 'petugas',
            ],
            [
                'name' => 'Muhamad Hayikal Yuliansyah',
                'email' => 'hayikal@gmail.com',
                'role' => 'pelapor',
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::firstOrNew([
                'email' => $account['email'],
            ]);

            $user->forceFill([
                'name' => $account['name'],
                'role' => $account['role'],
                'password' => Hash::make('12345678'),
                'email_verified_at' => now(),
            ])->save();
        }
    }
}
