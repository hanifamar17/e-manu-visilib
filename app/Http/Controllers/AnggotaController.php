<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    public function index(Request $r)
    {
        $f = $r->only(['q', 'aktif']);
        $items = Anggota::filter($f)->orderBy('nama')->paginate(25)->withQueryString();

        return view('admin.anggota.index', compact('items', 'f'));
    }

    public function create()
    {
        return view('admin.anggota.form', ['a' => new Anggota(['aktif' => true])]);
    }

    public function store(Request $r)
    {
        $a = Anggota::create($this->validasi($r, null));

        return redirect()->route('admin.anggota.index')->with('status', "{$a->nama} ditambahkan.");
    }

    public function edit(Anggota $anggota)
    {
        return view('admin.anggota.form', ['a' => $anggota]);
    }

    public function update(Request $r, Anggota $anggota)
    {
        $anggota->update($this->validasi($r, $anggota));

        return redirect()->route('admin.anggota.index')->with('status', 'Data anggota diperbarui.');
    }

    public function destroy(Anggota $anggota)
    {
        $anggota->delete(); // riwayat kunjungan tetap (snapshot)

        return back()->with('status', 'Anggota dihapus. Riwayat kunjungannya tetap tersimpan.');
    }

    private function validasi(Request $r, ?Anggota $a): array
    {
        $r->merge(['kode' => trim((string) $r->input('kode'))]);

        $d = $r->validate([
            'kode' => ['required', 'max:20', 'regex:/^[A-Za-z0-9._-]+$/', Rule::unique('anggota', 'kode')->ignore($a?->id)],
            'nama' => ['required', 'max:150'],
            'keterangan' => ['nullable', 'max:150'],
        ], Pesan::semua(), Pesan::atribut());
        $d['aktif'] = $r->boolean('aktif');

        return $d;
    }
}
