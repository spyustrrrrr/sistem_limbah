<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Relationship: BeritaAcara yang dibuat oleh user ini
     */
    public function beritaAcaraCreated()
    {
        return $this->hasMany(BeritaAcara::class, 'created_by');
    }

    /**
     * Relationship: BeritaAcara yang diverifikasi oleh user ini
     */
    public function beritaAcaraVerified()
    {
        return $this->hasMany(BeritaAcara::class, 'verified_by');
    }

    /**
     * Relationship: TandaTanganDigital dari user ini
     */
    public function tandaTangan()
    {
        return $this->hasMany(TandaTanganDigital::class);
    }

    /**
     * Check apakah user adalah admin
     */
    public function isAdmin()
    {
        return $this->hasRole('Admin');
    }

    /**
     * Check apakah user adalah petugas
     */
    public function isPetugas()
    {
        return $this->hasRole('Petugas');
    }

    /**
     * Check apakah user adalah pihak terkait
     */
    public function isPihakTerkait()
    {
        return $this->hasRole('Pihak Terkait');
    }
}