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
            ['email' => 'admin@soundpass.id'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas@soundpass.id'],
            [
                'name' => 'Nadia Kusuma',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@soundpass.id'],
            [
                'name' => 'Dimas Saputra',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        if (User::where('role', 'user')->count() < 8) {
            User::factory(7)->create([
                'role' => 'user',
            ]);
        }
    }
}
