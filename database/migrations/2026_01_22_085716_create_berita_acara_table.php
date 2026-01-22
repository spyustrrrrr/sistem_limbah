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
        Schema::create('berita_acara', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_ba')->unique();
            $table->enum('jenis', ['masuk', 'keluar']);
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->enum('status', ['draft', 'menunggu_ttd', 'ditandatangani', 'diverifikasi'])
                  ->default('draft');
            $table->boolean('is_published')->default(false); // Tambahkan untuk publikasi otomatis
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('verified_at')->nullable();
            $table->boolean('is_locked')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berita_acara');
    }
};