<?php

namespace App\Support;

use Carbon\Carbon;

/** Rentang ekspor. Tahun ajaran: 1 Juli – 30 Juni. Gasal: Jul–Des. Genap: Jan–Jun. */
class Rentang
{
    public static function tahunAjaranSaatIni(?Carbon $t = null): int
    {
        $t ??= now();
        return $t->month >= 7 ? $t->year : $t->year - 1;
    }

    public static function label(int $mulai): string
    {
        return $mulai.'/'.($mulai + 1);
    }

    /** @return array{0:Carbon,1:Carbon,2:string} dari, sampai, label */
    public static function hitung(string $jenis, ?string $bulan, ?string $ta, ?string $semester): array
    {
        if ($jenis === 'bulan') {
            $d = Carbon::createFromFormat('!Y-m', $bulan);
            return [$d->copy()->startOfMonth(), $d->copy()->endOfMonth(), $d->translatedFormat('F Y')];
        }

        $y = (int) substr((string) $ta, 0, 4);

        if ($jenis === 'semester' && $semester === 'gasal') {
            return [Carbon::create($y, 7, 1)->startOfDay(), Carbon::create($y, 12, 31)->endOfDay(), "Semester Gasal $ta"];
        }
        if ($jenis === 'semester') {
            return [Carbon::create($y + 1, 1, 1)->startOfDay(), Carbon::create($y + 1, 6, 30)->endOfDay(), "Semester Genap $ta"];
        }

        return [Carbon::create($y, 7, 1)->startOfDay(), Carbon::create($y + 1, 6, 30)->endOfDay(), "Tahun Ajaran $ta"];
    }
}
