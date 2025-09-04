<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('votes', function (Blueprint $table) {
            $table->id();                               // Primary Key
            $table->string('token')->unique();          // Token unik untuk pemilih
            $table->integer('paslon')->nullable();      // Paslon yang dipilih (1/2)
            $table->boolean('used')->default(false);    // Apakah token sudah dipakai
            $table->timestamps();                       // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};