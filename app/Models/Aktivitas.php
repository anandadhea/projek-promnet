<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Aktivitas extends Model
{
    use HasFactory;

    protected $table = 'aktivitas';

    protected $fillable = [
        'user_id',
        'nama_aktivitas',
        'kategori',
        'tingkat',
        'penyelenggara',
        'tanggal_mulai',
        'tanggal_selesai',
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
