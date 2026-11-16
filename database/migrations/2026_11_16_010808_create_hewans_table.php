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
    Schema::create('hewan', function (Blueprint $table) {
        $table->increments('hewan_id');
        $table->unsignedInteger('user_id');
        $table->string('nama_hewan', 50);
        $table->string('jenis_hewan', 30);
        $table->string('ras_hewan', 50);
        $table->string('umur_hewan', 20);
        $table->timestamps();

        $table->foreign('user_id')->references('user_id')->on('user')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hewan');
    }
};
