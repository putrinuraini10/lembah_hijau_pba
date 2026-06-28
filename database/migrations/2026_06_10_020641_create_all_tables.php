<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->timestamps();
        });

        Schema::create('informasi_umum', function (Blueprint $table) {
            $table->id();
            $table->string('kunci');
            $table->string('nilai');
            $table->timestamps();
        });

        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_fasilitas');
            $table->text('deskripsi');
            $table->string('ikon');
            $table->timestamps();
        });

        Schema::create('satwas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nama_ilmiah');
            $table->text('deskripsi');
            $table->string('ikon');
            $table->timestamps();
        });

        Schema::create('testimonis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pengunjung');
            $table->text('ulasan');
            $table->integer('bintang');
            $table->timestamps();
        });

        Schema::create('tikets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal_kunjungan');
            $table->integer('jumlah_tiket');
            $table->decimal('total_harga', 10, 2);
            $table->string('status');
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('tikets');
        Schema::dropIfExists('testimonis');
        Schema::dropIfExists('satwas');
        Schema::dropIfExists('fasilitas');
        Schema::dropIfExists('informasi_umum');
        Schema::dropIfExists('users');
    }
};