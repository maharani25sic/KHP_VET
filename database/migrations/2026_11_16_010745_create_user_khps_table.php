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
    Schema::create('user', function (Blueprint $table) {
        $table->increments('user_id');
        $table->string('username', 50);
        $table->string('password', 255);
        $table->string('nama_lengkap', 100);
        $table->string('no_hp', 15);
        $table->enum('level', ['admin', 'user'])->default('user');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};
