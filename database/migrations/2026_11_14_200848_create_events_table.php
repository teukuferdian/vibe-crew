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
    Schema::create('events', function (Blueprint $table) {
        $table->id(); // <-- Perbaikan di sini (tambahkan $table->)
        $table->string('title');
        $table->string('location');
        $table->string('date');
        $table->string('role_needed');
        $table->string('fee');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('events');
    }
};
