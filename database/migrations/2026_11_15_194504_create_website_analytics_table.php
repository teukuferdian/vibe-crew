<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_analytics', function (Blueprint $table) {
            $table->id();

            $table->string('event_type', 50);
            $table->string('visitor_id', 64)->nullable()->index();

            // Panjang kolom dibatasi agar aman untuk index MySQL.
            $table->string('page_path', 500)->nullable();
            $table->text('page_url')->nullable();
            $table->text('referrer')->nullable();

            $table->string('element', 100)->nullable();
            $table->string('device_type', 20)->nullable();

            $table->timestamps();

            // Index untuk pencarian berdasarkan jenis aktivitas dan waktu.
            $table->index(
                ['event_type', 'created_at'],
                'analytics_event_created_index'
            );

            // Index gabungan menggunakan prefix page_path.
            $table->index(
                [
                    DB::raw('page_path(100)'),
                    'event_type'
                ],
                'analytics_page_event_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_analytics');
    }
};
