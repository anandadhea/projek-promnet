<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KelompokMabim extends Model
{
    protected $table = 'kelompok_mabim';

    protected $fillable = [
        'nama_kelompok',
        'dosen_pa_id',
    ];

    // Relasi ke dosen PA
    public function dosenPa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_pa_id');
    }

    // Relasi ke mahasiswa dalam kelompok
    public function mahasiswa(): HasMany
    {
        return $this->hasMany(User::class, 'kelompok_mabim_id')
            ->where('role', 'mahasiswa');
    }
}