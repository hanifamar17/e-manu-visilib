<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    /** Penanda "orang yang sama" untuk hitung pengunjung unik (tamu dibedakan lewat nama). */
    public const IDENTITAS_SQL = "coalesce(master_id, concat('a', anggota_id), concat('t:', lower(nama)))";

    protected $table = 'kunjungan';
    protected $guarded = [];
    protected $casts = ['waktu_kunjungan' => 'datetime'];

    /** Buat dari hasil MasterLookup::cari() (atau data anggota lokal). */
    public static function dariIdentitas(array $o, Carbon $waktu, string $sumber): static
    {
        return static::create([
            'tipe' => $o['tipe'],
            'master_id' => $o['master_id'] ?? null,
            'anggota_id' => $o['anggota_id'] ?? null,
            'kode' => $o['kode'],
            'nama' => $o['nama'],
            'keterangan' => $o['keterangan'] ?? null,
            'waktu_kunjungan' => $waktu,
            'sumber' => $sumber,
        ]);
    }

    /** Filter: q, tipe, dari, sampai (tanggal atau Carbon). Tanpa urutan, aman untuk groupBy. */
    public function scopeFilter(Builder $q, array $f): Builder
    {
        if (! empty($f['q'])) {
            $s = '%'.str_replace(['%', '_'], ['\%', '\_'], $f['q']).'%';
            $q->where(fn ($w) => $w->where('nama', 'like', $s)->orWhere('kode', 'like', $s));
        }
        if (! empty($f['tipe'])) {
            $q->where('tipe', $f['tipe']);
        }
        if (! empty($f['dari'])) {
            $q->where('waktu_kunjungan', '>=', Carbon::parse($f['dari'])->startOfDay());
        }
        if (! empty($f['sampai'])) {
            $q->where('waktu_kunjungan', '<=', Carbon::parse($f['sampai'])->endOfDay());
        }
        return $q;
    }
}
