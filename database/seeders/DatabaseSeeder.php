<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin3@gmail.com'],
            [
                'name' => 'admin',
                'password' => bcrypt('password3'),
                'role' => 'admin',
            ]
        );
    }
}