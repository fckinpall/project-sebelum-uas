<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_desas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_instansi');
            $table->string('kepala_desa');
            $table->string('alamat');
            $table->string('jam_operasional');
            $table->text('visi');
            $table->text('misi');
            $table->text('deskripsi_umum');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_desas');
    }
};