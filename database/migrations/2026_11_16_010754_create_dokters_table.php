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
    Schema::create('dokter', function (Blueprint $table) {
        $table->increments('dokter_id');
        $table->string('nama_dokter', 100);
        $table->string('spesialis', 100);
        $table->enum('status_dokter', ['Ada', 'Tidak Ada'])->default('Ada');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokter');
    }
};
