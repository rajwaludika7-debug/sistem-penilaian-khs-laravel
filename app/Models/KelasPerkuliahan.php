<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KelasPerkuliahan extends Model
{
    protected $table = 'kelas_perkuliahan';
    protected $fillable = ['mata_kuliah_id', 'dosen_id', 'tahun_akademik_id', 'nama_kelas'];

    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class);
    }

    public function tahunAkademik(): BelongsTo
    {
        return $this->belongsTo(TahunAkademik::class);
    }

    public function nilaiKhs(): HasMany
    {
        return $this->hasMany(NilaiKhs::class);
    }
}