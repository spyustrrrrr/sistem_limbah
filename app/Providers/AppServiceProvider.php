<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\BeritaAcara;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    public function boot()
    {
        $this->registerPolicies();

        // Gate untuk edit berita acara
        Gate::define('edit-berita-acara-item', function (User $user, BeritaAcara $beritaAcara) {
            // Hanya creator yang bisa edit, dan hanya jika belum locked
            return $user->id === $beritaAcara->created_by && !$beritaAcara->is_locked;
        });

        // Gate untuk delete berita acara
        Gate::define('delete-berita-acara-item', function (User $user, BeritaAcara $beritaAcara) {
            // Admin atau creator bisa delete, tapi hanya jika belum locked
            return ($user->hasRole('Admin') || $user->id === $beritaAcara->created_by) 
                   && !$beritaAcara->is_locked;
        });
    }
}