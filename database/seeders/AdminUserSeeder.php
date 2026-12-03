<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = env('ADMIN_NAME');
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (!$name || !$email || !$password || strlen($password) < 12) {
            throw new RuntimeException(
                'Admin credentials are missing or password is too short.'
            );
        }

        // لا ننشئ حساباً إضافياً إذا كان هناك مستخدم بالفعل.
        if (User::query()->exists()) {
            return;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
        ]);
    }
}
