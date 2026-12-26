<?php

namespace App\Support;

/** Pesan validasi bahasa Indonesia (tanpa perlu paket lang). */
class Pesan
{
    public static function semua(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'required_if' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'unique' => ':attribute sudah dipakai.',
            'exists' => ':attribute tidak ditemukan.',
            'in' => ':attribute tidak valid.',
            'date' => ':attribute bukan tanggal yang valid.',
            'date_format' => 'Format :attribute tidak valid.',
            'regex' => 'Format :attribute tidak valid.',
            'email' => 'Format :attribute tidak valid.',
            'min' => ':attribute minimal :min karakter.',
        ];
    }

    public static function atribut(): array
    {
        return [
            'kode' => 'Kode', 'nama' => 'Nama', 'tipe' => 'Status', 'keterangan' => 'Keterangan',
            'waktu' => 'Waktu', 'tanggal' => 'Tanggal', 'jam' => 'Jam', 'dari' => 'Tanggal mulai', 'sampai' => 'Tanggal akhir',
            'jenis' => 'Jenis rentang', 'bulan' => 'Bulan', 'tahun_ajaran' => 'Tahun ajaran',
            'semester' => 'Semester', 'email' => 'Email', 'password' => 'Kata sandi',
        ];
    }
}
