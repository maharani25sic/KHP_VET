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
    Schema::create('rekam_medis', function (Blueprint $table) {
        $table->increments('rm_id');
        $table->unsignedInteger('hewan_id');
        $table->date('tanggal_periksa');
        $table->text('diagnosa');
        $table->text('terapi_obat');
        $table->timestamps();

        $table->foreign('hewan_id')->references('hewan_id')->on('hewan')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekam_medis');
    }
};
