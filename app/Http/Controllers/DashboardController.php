<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Kunjungan;
use App\Support\Rentang;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $hariIni = Kunjungan::filter(['dari' => today(), 'sampai' => today()]);
        [$ta1, $ta2] = Rentang::hitung('tahun_ajaran', null, Rentang::label(Rentang::tahunAjaranSaatIni()), null);

        $stat = [
            'hari_ini' => (clone $hariIni)->count(),
            'bulan_ini' => Kunjungan::filter(['dari' => now()->startOfMonth(), 'sampai' => now()->endOfMonth()])->count(),
            'tahun_ajaran' => Kunjungan::filter(['dari' => $ta1, 'sampai' => $ta2])->count(),
            'anggota_aktif' => Anggota::where('aktif', true)->count(),
        ];

        $perTipe = (clone $hariIni)->select('tipe', DB::raw('count(*) as total'))->groupBy('tipe')->pluck('total', 'tipe');
        $terakhir = Kunjungan::orderByDesc('waktu_kunjungan')->limit(10)->get();

        return view('admin.dashboard', compact('stat', 'perTipe', 'terakhir'));
    }
}
