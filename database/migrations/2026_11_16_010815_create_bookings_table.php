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
    Schema::create('booking', function (Blueprint $table) {
        $table->increments('booking_id');
        $table->unsignedInteger('user_id');
        $table->unsignedInteger('hewan_id');
        $table->unsignedInteger('dokter_id');
        $table->date('tanggal_booking');
        $table->text('keluhan');
        $table->integer('no_antrean');
        $table->enum('status_booking', ['Pending', 'Disetujui', 'Ditolak', 'Selesai'])->default('Pending');
        $table->string('nama_hewan', 100);
        $table->string('jenis_hewan', 50);
        $table->timestamps();

        $table->foreign('user_id')->references('user_id')->on('user')->onDelete('cascade');
        $table->foreign('hewan_id')->references('hewan_id')->on('hewan')->onDelete('cascade');
        $table->foreign('dokter_id')->references('dokter_id')->on('dokter')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
