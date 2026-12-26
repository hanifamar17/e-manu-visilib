<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Services\MasterLookup;
use App\Services\MasterTidakTerjangkau;
use App\Support\Pesan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index(Request $r)
    {
        $r->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date'], Pesan::semua(), Pesan::atribut());

        $f = $r->only(['q', 'tipe', 'dari', 'sampai']);
        $items = Kunjungan::filter($f)->orderByDesc('waktu_kunjungan')->paginate(25)->withQueryString();

        return view('admin.kunjungan.index', compact('items', 'f'));
    }

    public function create()
    {
        return view('admin.kunjungan.form', ['k' => new Kunjungan(['waktu_kunjungan' => now()])]);
    }

    public function store(Request $r, MasterLookup $lookup)
    {
        $d = $r->validate([
            'jenis' => 'required|in:kode,tamu',
            'tanggal' => 'required|date_format:Y-m-d',
            'jam' => ['required', 'regex:/^([01]\d|2[0-3]):[0-5]\d$/'],
            'kode' => 'required_if:jenis,kode|nullable|max:20',
            'nama' => 'required_if:jenis,tamu|nullable|max:150',
            'keterangan' => 'nullable|max:150',
        ], Pesan::semua(), Pesan::atribut());
        $waktu = Carbon::createFromFormat('Y-m-d H:i', $d['tanggal'].' '.$d['jam']);

        // "Simpan" -> kembali ke daftar. "Simpan & tambah lagi" -> tetap di form,
        // jenis/tanggal/jam tetap terisi (asal instansi juga untuk tamu), ID/nama dikosongkan.
        $selesai = function (string $pesan) use ($r, $d) {
            if (! $r->boolean('lagi')) {
                return redirect()->route('admin.kunjungan.index')->with('status', $pesan);
            }
            $tetap = $r->only(['jenis', 'tanggal', 'jam']);
            if ($d['jenis'] === 'tamu') {
                $tetap += $r->only('keterangan');
            }
            return redirect()->route('admin.kunjungan.create')->withInput($tetap)->with('status', $pesan);
        };

        if ($d['jenis'] === 'tamu') {
            $k = Kunjungan::dariIdentitas([
                'tipe' => 'tamu', 'kode' => null, 'nama' => trim($d['nama']), 'keterangan' => $d['keterangan'] ?? null,
            ], $waktu, 'tamu');
            return $selesai("Tamu {$k->nama} dicatat.");
        }

        try {
            $o = $lookup->cari(trim($d['kode']));
        } catch (MasterTidakTerjangkau $e) {
            report($e);
            return back()->withInput()->with('error', 'Master Data tidak terjangkau. Coba lagi, atau catat sebagai tamu.');
        }
        if (! $o) {
            return back()->withInput()->withErrors(['kode' => 'ID tidak ditemukan atau tidak aktif di Master Data / Anggota.']);
        }

        $k = Kunjungan::dariIdentitas($o, $waktu, 'manual');

        return $selesai("Kunjungan {$k->nama} dicatat.");
    }

    public function edit(Kunjungan $kunjungan)
    {
        return view('admin.kunjungan.form', ['k' => $kunjungan]);
    }

    public function update(Request $r, Kunjungan $kunjungan)
    {
        $rules = ['tanggal' => 'required|date_format:Y-m-d', 'jam' => ['required', 'regex:/^([01]\d|2[0-3]):[0-5]\d$/']];
        if ($kunjungan->sumber === 'tamu') { // hanya tamu yang namanya diketik petugas
            $rules += ['nama' => 'required|max:150', 'keterangan' => 'nullable|max:150'];
        }
        $d = $r->validate($rules, Pesan::semua(), Pesan::atribut());

        $kunjungan->waktu_kunjungan = Carbon::createFromFormat('Y-m-d H:i', $d['tanggal'].' '.$d['jam']);
        if ($kunjungan->sumber === 'tamu') {
            $kunjungan->nama = trim($d['nama']);
            $kunjungan->keterangan = $d['keterangan'] ?? null;
        }
        $kunjungan->save();

        return redirect()->route('admin.kunjungan.index')->with('status', 'Kunjungan diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();
        return back()->with('status', 'Kunjungan dihapus.');
    }
}
