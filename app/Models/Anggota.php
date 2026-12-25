<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $table = 'anggota';
    protected $guarded = [];
    protected $casts = ['aktif' => 'boolean'];

    public function scopeFilter(Builder $q, array $f): Builder
    {
        if (! empty($f['q'])) {
            $s = '%'.str_replace(['%', '_'], ['\%', '\_'], $f['q']).'%';
            $q->where(fn ($w) => $w->where('nama', 'like', $s)->orWhere('kode', 'like', $s));
        }
        if (isset($f['aktif']) && $f['aktif'] !== '') {
            $q->where('aktif', (bool) $f['aktif']);
        }
        return $q;
    }
}
