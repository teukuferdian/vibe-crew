<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
{
    Schema::table('talents', function (Blueprint $table) {
        $table->string('name')->nullable();          // Nama Lengkap Sesuai KTP
        $table->string('nickname')->nullable();      // Nama Panggilan
        $table->integer('age')->nullable();          // Usia (Tahun)
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('talents', function (Blueprint $table) {
            //
        });
    }
};
