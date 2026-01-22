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
        Schema::create('tanda_tangan_digital', function (Blueprint $table) {
            $table->id();
            $table->foreignId('berita_acara_id')
                  ->constrained('berita_acara')
                  ->onDelete('cascade');
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->string('nama_penandatangan');
            $table->string('jabatan');
            $table->text('signature_data'); // Base64 encoded signature atau hash
            $table->string('ip_address');
            $table->timestamp('signed_at');
            $table->timestamps();
            
            // Prevent duplicate signature dari user yang sama
            $table->unique(['berita_acara_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tanda_tangan_digital');
    }
};