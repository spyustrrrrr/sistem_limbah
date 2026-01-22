<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Limbah extends Model
{
    use HasFactory;

    protected $table = 'limbah';

    protected $fillable = [
        'berita_acara_id',
        'nama_limbah',
        'jenis_limbah',
        'kode_limbah',
        'jumlah',
        'satuan',
        'sumber_limbah',
        'tujuan_limbah',
        'deskripsi',
        'status'
    ];

    protected $casts = [
        'jumlah' => 'decimal:2'
    ];

    /**
     * Relationship: Limbah belongs to BeritaAcara
     */
    public function beritaAcara()
    {
        return $this->belongsTo(BeritaAcara::class);
    }

    /**
     * Get formatted jumlah dengan satuan
     */
    public function getFormattedJumlahAttribute()
    {
        return number_format($this->jumlah, 2, ',', '.') . ' ' . $this->satuan;
    }

    /**
     * Scope untuk filter berdasarkan jenis berita acara
     */
    public function scopeByJenisBA($query, $jenis)
    {
        return $query->whereHas('beritaAcara', function($q) use ($jenis) {
            $q->where('jenis', $jenis);
        });
    }

    /**
     * Scope untuk data yang sudah terverifikasi (publik)
     */
    public function scopeVerified($query)
    {
        return $query->whereHas('beritaAcara', function($q) {
            $q->where('is_locked', true)->where('status', 'diverifikasi');
        });
    }
}