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
        Schema::create('distributor', function (Blueprint $table) {
            $table->id();
            $table->string('nama_distributor');
            $table->timestamps();
        });

        Schema::create('komoditas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_komoditas');
            $table->timestamps();
        });
        Schema::create('periode', function (Blueprint $table) {
            $table->id();
            $table->integer('bulan'); // 1-12
            $table->integer('tahun');
            $table->string('nama_periode'); // Jan-2025, Feb-2025
            $table->timestamps();

            $table->unique(['bulan', 'tahun']);
        });

        Schema::create('stok', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode')->onDelete('cascade');
            $table->foreignId('distributor_id')->constrained('distributor')->onDelete('cascade');
            $table->foreignId('komoditas_id')->constrained('komoditas')->onDelete('cascade');
            $table->string('nama_produk', 250);
            $table->string('satuan', 10);
            $table->string('harga', 50)->default(0);
            $table->integer('stok_awal')->default(0);
            $table->integer('pengadaan')->default(0);
            $table->integer('jumlah')->default(0); // auto calculated
            $table->integer('penyaluran')->default(0);
            $table->integer('stok_akhir')->default(0); // auto calculated
            $table->timestamps();

            // Ensure unique combination
            $table->index(['distributor_id', 'komoditas_id', 'periode_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periode');
        Schema::dropIfExists('distributor');
        Schema::dropIfExists('komoditas');
        Schema::dropIfExists('stok');
    }
};
