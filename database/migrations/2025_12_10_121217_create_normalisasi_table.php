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
        Schema::create('kecamatan', function (Blueprint $table) {
            $table->id('id_kecamatan');
            $table->string('nama_kecamatan', 100);
            $table->timestamps();
            
            $table->unique('nama_kecamatan');
        });

        Schema::create('kelurahan', function (Blueprint $table) {
            $table->id('id_kelurahan');
            $table->foreignId('id_kecamatan')->constrained('kecamatan', 'id_kecamatan')->onDelete('restrict');
            $table->string('nama_kelurahan', 100);
            $table->timestamps();

            $table->index('id_kecamatan');
        });

        Schema::create('agama', function (Blueprint $table) {
            $table->id('id_agama');
            $table->string('nama_agama', 50);
            $table->timestamps();
            
            $table->unique('nama_agama');
        });

        Schema::create('kartu_keluarga', function (Blueprint $table) {
            $table->string('no_kk', 16)->primary();
            $table->foreignId('id_kelurahan')->constrained('kelurahan', 'id_kelurahan')->onDelete('restrict');
            $table->string('nama_lengkap', 100);
            $table->text('alamat');
            $table->timestamps();
            
            $table->index('id_kelurahan');
        });

        Schema::create('penduduk', function (Blueprint $table) {
            $table->string('nik', 16)->primary();
            $table->string('no_kk', 16);
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('status_hubungan_keluarga', 50);
            $table->foreignId('id_agama')->constrained('agama', 'id_agama')->onDelete('restrict');
            $table->string('nik_ibu', 16)->nullable();
            $table->string('nik_ayah', 16)->nullable();
            $table->timestamps();
            
            $table->foreign('no_kk')->references('no_kk')->on('kartu_keluarga')->onDelete('cascade');
            $table->foreign('nik_ibu')->references('nik')->on('penduduk')->onDelete('set null');
            $table->foreign('nik_ayah')->references('nik')->on('penduduk')->onDelete('set null');
        });

        Schema::create('jenis_status', function(Blueprint $table) {
            $table->id('id_jenis_status');
            $table->enum('nama_status', ['pendatang baru', 'asli']);
            $table->timestamps();
        });
        
        Schema::create('status_penduduk', function (Blueprint $table) {
            $table->id('id_status');
            $table->string('nik', 16);
            $table->foreignId('jenis_status')->references('id_jenis_status')->on('jenis_status')->onDelete('cascade');
            $table->date('tanggal_status');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            $table->foreign('nik')->references('nik')->on('penduduk')->onDelete('cascade');
        });


        Schema::create('validasi_data', function (Blueprint $table) {
            $table->id('id_validasi');
            $table->string('nik', 16);
            $table->enum('status_validasi', ['pending', 'diterima', 'ditolak'])->default('pending');
            $table->timestamp('tanggal_validasi')->nullable();
            $table->timestamps();
            
            $table->foreign('nik')->references('nik')->on('penduduk')->onDelete('cascade');
            $table->index('status_validasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kecamatan');
        Schema::dropIfExists('kelurahan');
        Schema::dropIfExists('agama');
        Schema::dropIfExists('kartu_keluarga');
        Schema::dropIfExists('penduduk');
        Schema::dropIfExists('status_penduduk');
        Schema::dropIfExists('validasi_data');
    }
};
