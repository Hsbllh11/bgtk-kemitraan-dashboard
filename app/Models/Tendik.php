<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tendik extends Model
{
    protected $table = 'tendiks';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'masa_kerja_tahun' => 'integer',
            'tanggal_lahir' => 'date',
            'tmt_pengangkatan' => 'date',
            'tmt_pagol_terakhir' => 'date',
            'tmt_tugas' => 'date',
            'update_penugasan' => 'date',
            'tmt_tambahan' => 'date',
            'update_tugas_tambahan' => 'date',
        ];
    }

    /** Pilihan tahun: rentang tetap + tahun yang sudah ada di database. */
    public static function tahunOptions(): array
    {
        $tahun = array_unique(array_merge(
            range(2024, 2030),
            static::query()->distinct()->pluck('tahun')->all()
        ));

        rsort($tahun);

        return array_combine($tahun, $tahun);
    }
}