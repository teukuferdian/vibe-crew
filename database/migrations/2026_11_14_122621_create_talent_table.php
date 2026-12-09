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
        Schema::create('talents', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel users
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Detail Profil Talent/Crew
            $table->string('category'); // Contoh: Usher, MC, Crew Lapangan, Promotor
            $table->string('city');     // Kota domisili talent
            $table->string('phone');    // Nomor kontak / WhatsApp
            $table->text('bio')->nullable(); // Deskripsi singkat / pengalaman
            $table->string('photo')->nullable(); // Path foto profil utama
            
            // Status verifikasi oleh Admin
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('talents');
    }
};