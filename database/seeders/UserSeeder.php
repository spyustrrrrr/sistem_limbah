<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin User
        $admin = User::firstOrCreate(
            [
                'email' => 'admin@limbah.com'
            ],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
            ]
        );
        if (!$admin->hasRole('Admin')) {
            $admin->assignRole('Admin');
        }

        // Petugas User
        $petugas = User::firstOrCreate(
            [
                'email' => 'petugas@limbah.com'
            ],
            [
                'name' => 'Petugas Limbah',
                'password' => Hash::make('password'),
            ]
        );
        if (!$petugas->hasRole('Petugas')) {
            $petugas->assignRole('Petugas');
        }

        // Pihak Terkait User
        $pihak = User::firstOrCreate(
            [
                'email' => 'pihak@limbah.com'
            ],
            [
                'name' => 'Pihak Terkait',
                'password' => Hash::make('password'),
            ]
        );
        if (!$pihak->hasRole('Pihak Terkait')) {
            $pihak->assignRole('Pihak Terkait');
        }

        // Publik User (guest/visitor)
        $publik = User::firstOrCreate(
            [
                'email' => 'publik@limbah.com'
            ],
            [
                'name' => 'Publik',
                'password' => Hash::make('password'),
            ]
        );
        if (!$publik->hasRole('Publik')) {
            $publik->assignRole('Publik');
        }
    }
}
