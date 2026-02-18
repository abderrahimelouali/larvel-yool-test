<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Add Abderrahim
        User::updateOrCreate(
            ['email' => 'dev.abderrahimelouali@gmail.com'],
            [
                'id' => 204,
                'name' => 'ABDERRAHIM',
                'password' => Hash::make('2004test 2026'),
            ]
        );

        // Add azerty
        User::updateOrCreate(
            ['email' => 'azerty@gmail.com'],
            [
                'id' => 123456,
                'name' => 'azerty',
                'password' => Hash::make('azertyazerty'),
            ]
        );
    }
}
