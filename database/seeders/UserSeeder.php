<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'ridwansaint04@gmail.com'],
            [
                'name' => 'Ridwan Saint',
                'password' => Hash::make('Ridwan123'),
            ]
        );
    }
}