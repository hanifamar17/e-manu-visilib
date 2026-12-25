<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('anggota', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 20)->unique();      // isi kartu anggota, mis. AG-001
            $t->string('nama', 150);
            $t->string('keterangan', 150)->nullable(); // instansi / alamat
            $t->boolean('aktif')->default(true)->index();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};
