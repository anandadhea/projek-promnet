<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prestasi extends Model
{
    use HasFactory;

    protected $table = 'prestasi';

    protected $fillable = [
        'user_id',
        'nama_prestasi',
        'jenis',
        'tingkat',
        'peringkat',
        'penyelenggara',
        'tanggal',
        'deskripsi',
        'bukti',
        'status',
        'alasan_penolakan'
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

