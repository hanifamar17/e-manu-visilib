<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Support\Pesan;
use App\Support\Rentang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class EksporController extends Controller
{
    public function index()
    {
        $now = Rentang::tahunAjaranSaatIni();
        $pertama = Kunjungan::min('waktu_kunjungan');
        $awal = $pertama ? Rentang::tahunAjaranSaatIni(\Carbon\Carbon::parse($pertama)) : $now;
        $daftarTa = [];
        for ($y = $now; $y >= $awal; $y--) {
            $daftarTa[Rentang::label($y)] = Rentang::label($y);
        }

        return view('admin.ekspor', ['daftarTa' => $daftarTa, 'taSekarang' => Rentang::label($now)]);
    }

    public function unduh(Request $r)
    {
        $d = $r->validate([
            'jenis' => 'required|in:bulan,semester,tahun_ajaran',
            'bulan' => ['required_if:jenis,bulan', 'nullable', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'tahun_ajaran' => ['required_if:jenis,semester,tahun_ajaran', 'nullable', 'regex:/^\d{4}\/\d{4}$/'],
            'semester' => 'required_if:jenis,semester|nullable|in:gasal,genap',
            'tipe' => 'nullable|in:'.implode(',', array_keys(config('visilib.tipe'))),
        ], Pesan::semua(), Pesan::atribut());

        if ($d['jenis'] !== 'bulan') {
            [$a, $b] = array_map('intval', explode('/', $d['tahun_ajaran']));
            if ($b !== $a + 1) {
                return back()->withErrors(['tahun_ajaran' => 'Tahun ajaran harus berurutan, contoh 2026/2027.'])->withInput();
            }
        }

        [$dari, $sampai, $label] = Rentang::hitung($d['jenis'], $d['bulan'] ?? null, $d['tahun_ajaran'] ?? null, $d['semester'] ?? null);
        $tipe = $d['tipe'] ?? '';
        $tipeLabel = config('visilib.tipe');

        $dasar = Kunjungan::filter(['dari' => $dari, 'sampai' => $sampai, 'tipe' => $tipe]); // tanpa urutan

        $ss = new Spreadsheet();

        // Sheet 1: detail
        $s1 = $ss->getActiveSheet();
        $s1->setTitle('Kunjungan');
        foreach (['No', 'Tanggal', 'Jam', 'ID', 'Nama', 'Status', 'Kelas / Jabatan / Asal', 'Sumber'] as $i => $h) {
            $s1->setCellValue([$i + 1, 1], $h);
        }
        $row = 2;
        foreach ((clone $dasar)->orderBy('waktu_kunjungan')->cursor() as $n => $k) {
            $s1->setCellValue([1, $row], $n + 1);
            $s1->setCellValue([2, $row], $k->waktu_kunjungan->format('d-m-Y'));
            $s1->setCellValue([3, $row], $k->waktu_kunjungan->format('H:i:s'));
            $s1->setCellValueExplicit([4, $row], (string) $k->kode, DataType::TYPE_STRING); // jaga angka 0 di depan; tamu = kosong
            $s1->setCellValue([5, $row], $k->nama);
            $s1->setCellValue([6, $row], $tipeLabel[$k->tipe] ?? $k->tipe);
            $s1->setCellValueExplicit([7, $row], (string) $k->keterangan, DataType::TYPE_STRING);
            $s1->setCellValue([8, $row], config('visilib.sumber')[$k->sumber] ?? $k->sumber);
            $row++;
        }
        $s1->getStyle('A1:H1')->getFont()->setBold(true);
        $s1->freezePane('A2');
        foreach (range('A', 'H') as $c) {
            $s1->getColumnDimension($c)->setAutoSize(true);
        }

        // Sheet 2: rekap
        $s2 = $ss->createSheet();
        $s2->setTitle('Rekap');
        $total = (clone $dasar)->count();
        $unik = (int) (clone $dasar)->selectRaw('count(distinct '.Kunjungan::IDENTITAS_SQL.') as n')->value('n');
        $s2->setCellValue('A1', 'Rekap Kunjungan Perpustakaan');
        $s2->setCellValue('A2', 'Periode');
        $s2->setCellValue('B2', $label.' ('.$dari->format('d-m-Y').' s.d. '.$sampai->format('d-m-Y').')');
        $s2->setCellValue('A3', 'Total kunjungan');
        $s2->setCellValue('B3', $total);
        $s2->setCellValue('A4', 'Pengunjung unik');
        $s2->setCellValue('B4', $unik);

        $r2 = 6;
        foreach (['Status', 'Kunjungan', 'Pengunjung unik'] as $i => $h) {
            $s2->setCellValue([$i + 1, $r2], $h);
        }
        $s2->getStyle("A$r2:C$r2")->getFont()->setBold(true);
        $perTipe = (clone $dasar)->select('tipe', DB::raw('count(*) as total'), DB::raw('count(distinct '.Kunjungan::IDENTITAS_SQL.') as unik'))
            ->groupBy('tipe')->get();
        foreach ($perTipe as $t) {
            $r2++;
            $s2->setCellValue([1, $r2], $tipeLabel[$t->tipe] ?? $t->tipe);
            $s2->setCellValue([2, $r2], (int) $t->total);
            $s2->setCellValue([3, $r2], (int) $t->unik);
        }

        $r2 += 2;
        $s2->setCellValue([1, $r2], 'Tanggal');
        $s2->setCellValue([2, $r2], 'Kunjungan');
        $s2->getStyle("A$r2:B$r2")->getFont()->setBold(true);
        $perHari = (clone $dasar)->select(DB::raw('date(waktu_kunjungan) as hari'), DB::raw('count(*) as total'))
            ->groupBy('hari')->orderBy('hari')->get();
        foreach ($perHari as $h) {
            $r2++;
            $s2->setCellValue([1, $r2], date('d-m-Y', strtotime($h->hari)));
            $s2->setCellValue([2, $r2], (int) $h->total);
        }
        $s2->getStyle('A1')->getFont()->setBold(true)->setSize(13);
        foreach (['A', 'B', 'C'] as $c) {
            $s2->getColumnDimension($c)->setAutoSize(true);
        }
        $ss->setActiveSheetIndex(0);

        $nama = 'kunjungan-perpustakaan-'.Str::slug($label).($tipe ? '-'.$tipe : '').'.xlsx';

        return response()->streamDownload(function () use ($ss) {
            (new Xlsx($ss))->save('php://output');
        }, $nama, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }
}
