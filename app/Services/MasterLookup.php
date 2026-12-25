<?php

namespace App\Services;

use App\Models\Anggota;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Cari satu orang dari kode scan.
 * Urutan: Anggota lokal -> Master Data (siswa/nisn/{nisn}, guru/kode/{kode}, tendik/kode/{kode}).
 * Kembalian: ['tipe','master_id','anggota_id','kode','nama','keterangan'] atau null (tidak ada / nonaktif).
 * Melempar MasterTidakTerjangkau bila Master Data tidak bisa dihubungi.
 */
class MasterLookup
{
    public function cari(string $kode): ?array
    {
        $kode = trim($kode);
        if (! preg_match('/^[A-Za-z0-9._-]{1,20}$/', $kode)) {
            return null;
        }

        if ($a = Anggota::where('kode', $kode)->where('aktif', true)->first()) {
            return [
                'tipe' => 'anggota', 'master_id' => null, 'anggota_id' => $a->id,
                'kode' => $a->kode, 'nama' => $a->nama, 'keterangan' => $a->keterangan,
            ];
        }

        $kunci = 'visilib.master.'.sha1(strtolower($kode));
        $cache = Cache::get($kunci);
        if ($cache !== null) {
            return $cache === false ? null : $cache;
        }

        try {
            $hasil = $this->dariMaster($kode);
        } catch (ConnectionException $e) {
            throw new MasterTidakTerjangkau($e->getMessage(), 0, $e);
        }

        Cache::put($kunci, $hasil ?? false, $hasil ? (int) config('visilib.master.cache_detik') : 30);

        return $hasil;
    }

    private function dariMaster(string $kode): ?array
    {
        $urut = ctype_digit($kode) ? ['siswa', 'guru', 'tendik'] : ['guru', 'tendik'];

        foreach ($urut as $t) {
            $r = $t === 'siswa' ? $this->siswa($kode) : $this->gtk($t, $kode);
            if ($r) {
                return $r;
            }
        }
        return null;
    }

    private function siswa(string $kode): ?array
    {
        $res = $this->http()->get('siswa/nisn/'.rawurlencode($kode));
        if ($res->status() === 404) {
            return null;
        }
        $this->periksa($res);

        $row = $res->json('data');
        if (! is_array($row) || empty($row['id']) || empty($row['nama'])) {
            return null;
        }
        if (strtolower((string) ($row['status'] ?? 'aktif')) !== 'aktif') {
            return null;
        }
        return [
            'tipe' => 'siswa', 'master_id' => $row['id'], 'anggota_id' => null,
            'kode' => (string) ($row['nisn'] ?? $kode), 'nama' => $row['nama'],
            'keterangan' => Arr::get($row, 'kelas_umum.nama') ?? Arr::get($row, 'kelas_diniyah.nama'),
        ];
    }

    private function gtk(string $tipe, string $kode): ?array
    {
        $res = $this->http()->get($tipe.'/kode/'.rawurlencode($kode));
        if ($res->status() === 404) {
            return null;
        }
        $this->periksa($res);

        $row = $res->json('data');
        if (! is_array($row) || empty($row['id']) || empty($row['nama'])) {
            return null;
        }
        if (($row['status'] ?? 'aktif') !== 'aktif') {
            return null;
        }
        return [
            'tipe' => $tipe, 'master_id' => $row['id'], 'anggota_id' => null,
            'kode' => (string) ($row['kode'] ?? $kode), 'nama' => $row['nama'], 'keterangan' => null,
        ];
    }

    private function http(): PendingRequest
    {
        $c = config('visilib.master');
        if (! $c['url'] || ! $c['token']) {
            throw new MasterTidakTerjangkau('MASTER_API_URL / MASTER_API_TOKEN belum diisi di .env');
        }
        return Http::baseUrl(rtrim($c['url'], '/'))->withToken($c['token'])->acceptJson()->timeout((int) $c['timeout']);
    }

    private function periksa(Response $res): void
    {
        if ($res->failed()) {
            throw new MasterTidakTerjangkau('Master Data membalas HTTP '.$res->status());
        }
    }
}