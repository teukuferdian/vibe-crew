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
        $table->integer('height')->nullable(); // Tinggi badan (cm)
        $table->integer('weight')->nullable(); // Berat badan (kg)
        $table->string('experience_years')->nullable(); // Lama pengalaman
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
