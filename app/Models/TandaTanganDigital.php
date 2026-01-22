<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TandaTanganDigital extends Model
{
    use HasFactory;

    protected $table = 'tanda_tangan_digital';

    protected $fillable = [
        'berita_acara_id',
        'user_id',
        'nama_penandatangan',
        'jabatan',
        'signature_data',
        'ip_address',
        'signed_at'
    ];

    protected $casts = [
        'signed_at' => 'datetime'
    ];

    /**
     * Relationship: TandaTanganDigital belongs to BeritaAcara
     */
    public function beritaAcara()
    {
        return $this->belongsTo(BeritaAcara::class);
    }

    /**
     * Relationship: TandaTanganDigital belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get formatted signed date
     */
    public function getFormattedSignedAtAttribute()
    {
        return $this->signed_at->format('d/m/Y H:i:s');
    }

    /**
     * Automatically set signed_at and ip_address before creating
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->signed_at) {
                $model->signed_at = now();
            }
            if (!$model->ip_address) {
                $model->ip_address = request()->ip();
            }
        });
    }
}