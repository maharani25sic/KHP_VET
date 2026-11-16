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
    Schema::create('pembayaran_dp', function (Blueprint $table) {
        $table->increments('dp_id');
        $table->unsignedInteger('booking_id');
        $table->integer('jumlah_dp');
        $table->string('bukti_transfer', 255);
        $table->string('status_verifikasi', 50);
        $table->dateTime('tanggal_pembayaran');
        $table->timestamps();

        $table->foreign('booking_id')->references('booking_id')->on('booking')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_dp');
    }
};
