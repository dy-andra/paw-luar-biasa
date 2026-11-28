<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'owner@batalion.com'],
            [
                'name' => 'Owner Batalion',
                'password' => 'owner12345',
                'role' => 'owner',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'capster1@batalion.com'],
            [
                'name' => 'Capster Satu',
                'password' => 'capster12345',
                'role' => 'capster',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'capster2@batalion.com'],
            [
                'name' => 'Capster Dua',
                'password' => 'capster12345',
                'role' => 'capster',
                'is_active' => true,
            ]
        );
    }
}
