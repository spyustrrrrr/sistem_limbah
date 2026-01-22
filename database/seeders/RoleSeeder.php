<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

// database/seeders/RoleSeeder.php
class RoleSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Buat permissions
        $permissions = [
            // Berita Acara
            'create-berita-acara',
            'edit-berita-acara',
            'delete-berita-acara',
            'verify-berita-acara',
            
            // Limbah
            'create-limbah',
            'edit-limbah',
            'delete-limbah',
            'view-limbah',
            
            // Tanda Tangan
            'sign-berita-acara',
            
            // Management
            'manage-users',
            'view-all-data',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Buat roles dan assign permissions
        
        // Admin - Full Access
        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin->givePermissionTo(Permission::all());

        // Petugas - Buat BA dan Input Limbah
        $petugas = Role::firstOrCreate(['name' => 'Petugas', 'guard_name' => 'web']);
        $petugas->givePermissionTo([
            'create-berita-acara',
            'edit-berita-acara',
            'create-limbah',
            'edit-limbah',
            'view-limbah',
        ]);

        // Pihak Terkait - TTD BA
        $pihakTerkait = Role::firstOrCreate(['name' => 'Pihak Terkait', 'guard_name' => 'web']);
        $pihakTerkait->givePermissionTo([
            'sign-berita-acara',
            'view-limbah',
        ]);

        // Publik - Hanya Lihat (tidak perlu permission khusus)
        Role::firstOrCreate(['name' => 'Publik', 'guard_name' => 'web']);
    }
}