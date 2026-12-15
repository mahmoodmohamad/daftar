<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->firstOrCreate(
            ['email' => 'demo@daftar.test'],
            [
                'name' => 'مستخدم دفتر',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
            ],
        );

        $this->call(DemoDataSeeder::class);
        $user->forceFill(['email' => 'demo@daftar.test', 'role' => User::ROLE_ADMIN, 'is_active' => true])->save();

        $this->command?->info('Demo login: demo@daftar.test / password');
    }
}
