<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Services\MasterLookup;
use App\Services\MasterTidakTerjangkau;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function form()
    {
        return view('scan', ['hariIni' => $this->hariIni(), 'terakhir' => $this->terakhir()]);
    }

    /** 5 kunjungan terakhir hari ini: hanya jam dan status, tanpa nama. */
    private function terakhir(): array
    {
        $tipe = config('visilib.tipe');

        return Kunjungan::filter(['dari' => today(), 'sampai' => today()])
            ->orderByDesc('waktu_kunjungan')->limit(5)->get()
            ->map(fn ($k) => ['jam' => $k->waktu_kunjungan->format('H:i'), 'status' => $tipe[$k->tipe] ?? $k->tipe])
            ->all();
    }

    private function hariIni(): int
    {
        return Kunjungan::filter(['dari' => today(), 'sampai' => today()])->count();
    }

    public function store(Request $r, MasterLookup $lookup)
    {
        $kode = trim((string) $r->input('kode'));
        if ($kode === '' || strlen($kode) > 40) {
            return response()->json(['success' => false]);
        }

        try {
            $o = $lookup->cari($kode);
        } catch (MasterTidakTerjangkau $e) {
            report($e);
            return response()->json(['success' => false, 'galat' => true]);
        }

        if (! $o) {
            return response()->json(['success' => false]);
        }

        $cd = (int) config('visilib.cooldown_menit');
        if ($cd > 0) {
            $ulang = Kunjungan::where('tipe', $o['tipe'])->where('kode', $o['kode'])
                ->where('waktu_kunjungan', '>', now()->subMinutes($cd))->exists();
            if ($ulang) {
                return response()->json(['success' => true, 'nama' => $o['nama'], 'ulang' => true, 'hari_ini' => $this->hariIni(), 'terakhir' => $this->terakhir()]);
            }
        }

        Kunjungan::dariIdentitas($o, now(), 'scan');

        return response()->json(['success' => true, 'nama' => $o['nama'], 'ulang' => false, 'hari_ini' => $this->hariIni(), 'terakhir' => $this->terakhir()]);
    }
}