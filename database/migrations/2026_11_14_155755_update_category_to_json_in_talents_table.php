<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('talents', function (Blueprint $table) {
            // Hapus kolom category yang lama (tipe string)
            $table->dropColumn('category');
        });

        Schema::table('talents', function (Blueprint $table) {
            // Buat ulang kolom category dengan tipe JSON
            $table->json('category')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('talents', function (Blueprint $table) {
            $table->dropColumn('category');
        });

        Schema::table('talents', function (Blueprint $table) {
            $table->string('category')->nullable();
        });
    }
};