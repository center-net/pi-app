<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'admin@admin.com';

        $existing = User::query()->where('email', $email)->first();
        if ($existing) {
            return;
        }

        $user = new User([
            'name' => 'Administrator',
            'email' => $email,
            'password' => '123123',
        ]);

        $user->pi_uid = (string) Str::uuid();
        $user->save();
    }
}
