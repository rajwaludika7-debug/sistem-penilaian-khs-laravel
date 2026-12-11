<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dosen extends Model
{
    protected $table = 'dosen';
    protected $fillable = ['user_id', 'nidn', 'nama_dosen', 'no_telepon'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kelasPerkuliahan(): HasMany
    {
        return $this->hasMany(KelasPerkuliahan::class);
    }
}