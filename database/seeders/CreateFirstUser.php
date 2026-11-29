<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateFirstUser extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@vandrent.test',
            'password' => Hash::make('admin12345'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Raihan Hersa',
            'email'    => 'pelanggan@vandrent.test',
            'password' => Hash::make('pelanggan123'),
            'role'     => 'pelanggan',
        ]);
    }
}
