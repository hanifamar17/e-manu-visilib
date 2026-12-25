<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $t) {
            $t->id();
            $t->string('tipe', 12)->index();               // siswa|guru|tendik|anggota|tamu
            $t->string('master_id', 40)->nullable()->index(); // ULID Master Data (siswa/guru/tendik)
            $t->foreignId('anggota_id')->nullable()->constrained('anggota')->nullOnDelete();
            $t->string('kode', 40)->nullable()->index();   // NISN / kode guru-tendik / kode anggota (tamu: kosong)
            // snapshot saat kunjungan, supaya riwayat & ekspor tetap utuh
            $t->string('nama', 150);
            $t->string('keterangan', 150)->nullable();     // kelas / jabatan / asal instansi
            $t->dateTime('waktu_kunjungan')->index();
            $t->string('sumber', 10)->default('scan');     // scan|manual|tamu
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
