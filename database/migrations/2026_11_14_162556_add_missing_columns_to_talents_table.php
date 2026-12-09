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
        if (!Schema::hasColumn('talents', 'name')) {
            $table->string('name')->nullable();
        }
        if (!Schema::hasColumn('talents', 'nickname')) {
            $table->string('nickname')->nullable();
        }
        if (!Schema::hasColumn('talents', 'age')) {
            $table->integer('age')->nullable();
        }
        if (!Schema::hasColumn('talents', 'address')) {
            $table->text('address')->nullable();
        }
        if (!Schema::hasColumn('talents', 'action_photo')) {
            $table->string('action_photo')->nullable();
        }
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
