<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('limbah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('berita_acara_id')
                  ->constrained('berita_acara')
                  ->onDelete('cascade');
            $table->string('nama_limbah');
            $table->string('jenis_limbah'); // B3, Non-B3, Organik, Anorganik
            $table->string('kode_limbah')->nullable();
            $table->decimal('jumlah', 10, 2);
            $table->string('satuan'); // kg, ton, liter, m3
            $table->string('sumber_limbah')->nullable();
            $table->string('tujuan_limbah')->nullable();
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['draft', 'diverifikasi', 'dipublikasikan'])
                  ->default('draft'); // Status limbah mengikuti status berita acara
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('limbah');
    }
};