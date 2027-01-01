<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->increments('pemesanan_id');
            $table->string('kode_pemesanan', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('portofolio_id')->nullable();
            $table->string('nama_acara', 150);
            $table->string('lokasi_acara', 150);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->unsignedInteger('durasi_hari')->default(1);
            $table->string('no_telepon', 30)->nullable();
            $table->text('catatan')->nullable();
            $table->unsignedInteger('rekening_id')->nullable();
            $table->decimal('total_harga', 14, 2)->default(0);
            $table->enum('status', ['menunggu', 'dikonfirmasi', 'selesai', 'dibatalkan'])->default('menunggu');
            $table->timestamps();

            $table->foreign('portofolio_id')
                ->references('portofolio_id')->on('portofolio')
                ->nullOnDelete();
            $table->foreign('rekening_id')
                ->references('rekening_id')->on('rekening')
                ->nullOnDelete();
        });

        Schema::create('pemesanan_detail', function (Blueprint $table) {
            $table->increments('detail_id');
            $table->unsignedInteger('pemesanan_id');
            $table->unsignedInteger('layanan_id');
            $table->unsignedInteger('jumlah')->default(1);
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('subtotal', 14, 2);
            $table->timestamps();

            $table->foreign('pemesanan_id')
                ->references('pemesanan_id')->on('pemesanan')
                ->cascadeOnDelete();
            $table->foreign('layanan_id')
                ->references('layanan_id')->on('layanan')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan_detail');
        Schema::dropIfExists('pemesanan');
    }
};
