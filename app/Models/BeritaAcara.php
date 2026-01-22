<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BeritaAcara extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'berita_acara';

    protected $fillable = [
        'nomor_ba',
        'jenis',
        'tanggal',
        'keterangan',
        'status',
        'created_by',
        'verified_by',
        'verified_at',
        'is_locked',
        'is_published'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'verified_at' => 'datetime',
        'is_locked' => 'boolean'
    ];

    /**
     * Relationship: BeritaAcara has many Limbah
     */
    public function limbah()
    {
        return $this->hasMany(Limbah::class);
    }

    /**
     * Relationship: BeritaAcara has many TandaTanganDigital
     */
    public function tandaTangan()
    {
        return $this->hasMany(TandaTanganDigital::class);
    }

    /**
     * Relationship: User yang membuat berita acara
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relationship: User yang memverifikasi berita acara
     */
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Generate nomor BA otomatis
     * Format: BA-IN/YYYYMMDD/0001 atau BA-OUT/YYYYMMDD/0001
     */
    public static function generateNomorBA($jenis)
    {
        $prefix = $jenis === 'masuk' ? 'BA-IN' : 'BA-OUT';
        $date = date('Ymd');
        
        // Cari nomor terakhir di hari ini
        $last = self::where('nomor_ba', 'like', "$prefix/$date/%")
                    ->latest('id')
                    ->first();
        
        $number = $last ? (int)substr($last->nomor_ba, -4) + 1 : 1;
        
        return sprintf('%s/%s/%04d', $prefix, $date, $number);
    }

    /**
     * Check apakah berita acara sudah diverifikasi
     */
    public function isVerified()
    {
        return $this->status === 'diverifikasi';
    }

    /**
     * Check apakah sudah ditandatangani semua pihak
     */
    public function isFullySigned()
    {
        return $this->status === 'ditandatangani' || $this->status === 'diverifikasi';
    }

    /**
     * Check apakah bisa diedit
     */
    public function canBeEdited()
    {
        return !$this->is_locked && $this->status === 'draft';
    }

    /**
     * Set berita acara menjadi diverifikasi dan otomatis publish
     */
    public function verifyAndPublish($verifierId)
    {
        $this->update([
            'status' => 'diverifikasi',
            'verified_by' => $verifierId,
            'verified_at' => now(),
            'is_locked' => true,
            'is_published' => true,
        ]);
    }
}