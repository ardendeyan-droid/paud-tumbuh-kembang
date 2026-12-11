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
            ['email' => 'admin@paud.com'],
            [
                'name'     => 'Administrator PAUD',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
                'kelas'    => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'erna@paud.com'],
            [
                'name'     => 'Bu Erna, S.Pd',
                'password' => Hash::make('password123'),
                'role'     => 'guru',
                'kelas'    => 'Kelas A',
            ]
        );

        User::updateOrCreate(
            ['email' => 'irma@paud.com'],
            [
                'name'     => 'Bu Irma, S.Pd',
                'password' => Hash::make('password123'),
                'role'     => 'guru',
                'kelas'    => 'Kelas B',
            ]
        );

        User::updateOrCreate(
            ['email' => 'ida@paud.com'],
            [
                'name'     => 'Bu Ida, S.Pd',
                'password' => Hash::make('password123'),
                'role'     => 'guru',
                'kelas'    => 'Kelas C',
            ]
        );
    }
}
