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
        Schema::create('pelaku_usaha', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelaku_usaha');
            $table->text('alamat_usaha')->nullable();
            $table->string('nib', 20);
            $table->date('tanggal_terbit_oss')->nullable();
            $table->string('no_telp', 50)->nullable();
            $table->timestamps();

            $table->index('nama_pelaku_usaha', 'idx_nama_perusahaan');
            $table->index('nib', 'idx_nib');
        });
        Schema::create('kbli', function (Blueprint $table) {
            $table->id();
            $table->string('judul_kbli');
            $table->string('kode_kbli');
            $table->timestamps();

            $table->index('judul_kbli', 'idx_judul_kbli');
        });

        Schema::create('data_usaha', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelaku_usaha_id')->constrained('pelaku_usaha')->onDelete('cascade');
            $table->foreignId('kbli_id')->constrained('kbli')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['pelaku_usaha_id', 'kbli_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelaku_usaha');
        Schema::dropIfExists('kbli');
    }
};
