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
        Schema::create('siswas', function (Blueprint $table) {
            $table->integer('nis')->primary();
            $table->string('password', 100);
            $table->timestamps();
            $table->rememberToken();
        });

        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('username', 100);
            $table->string('password', 100);
            $table->timestamps();
            $table->rememberToken();
        });

        Schema::create('kategori', function (Blueprint $table) {
            $table->bigIncrements('id_kategori');
            $table->string('judul_kategori', 50);
            $table->string('keterangan_kategori', 255);
            $table->timestamps();
        });

        Schema::create('input_aspirasi', function (Blueprint $table) {
            $table->bigIncrements('id_pelaporan');
            $table->integer('nis');
            $table->foreign('nis')->references('nis')->on('siswas')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('id_kategori')->constrained('kategori', 'id_kategori')->onUpdate('cascade')->onDelete('cascade');
            $table->string('lokasi', 100)->nullable();
            $table->string('aspirasi', 255);
            $table->timestamps();
        });

        Schema::create('aspirasi', function (Blueprint $table) {
            $table->bigIncrements('id_aspirasi');
            $table->enum('status', ['menunggu', 'proses', 'selesai', 'ditolak'])->default('menunggu');
            $table->foreignId('id_kategori')->constrained('kategori', 'id_kategori')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('id_pelaporan')->constrained('input_aspirasi', 'id_pelaporan')->onUpdate('cascade')->onDelete('cascade');
            $table->tinyInteger('feedback')->unsigned()->nullable();
            $table->string('balasan_admin', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('input_aspirasi');
        Schema::dropIfExists('aspirasi');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('input_aspirasi');
        Schema::dropIfExists('admins');
        Schema::dropIfExists('siswas');
    }
};
