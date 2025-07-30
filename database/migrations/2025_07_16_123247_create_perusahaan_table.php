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
        Schema::create('perusahaan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan');
            $table->text('alamat_usaha')->nullable();
            $table->string('nib', 20);
            $table->date('tanggal_terbit_oss')->nullable();
            $table->string('no_telp', 50)->nullable();
            $table->timestamps();

            $table->index('nama_perusahaan', 'idx_nama_perusahaan');
            $table->index('nib', 'idx_nib');
        });
        Schema::create('kbli', function (Blueprint $table) {
            $table->id();
            $table->string('judul_kbli');
            $table->string('kode_kbli');
            $table->timestamps();

            $table->index('judul_kbli', 'idx_judul_kbli');
        });

        Schema::create('perusahaan_kbli', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_perusahaan')->constrained('perusahaan')->onDelete('cascade');
            $table->foreignId('id_kbli')->constrained('kbli')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['id_perusahaan', 'id_kbli']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perusahaan');
        Schema::dropIfExists('kbli');
    }
};
