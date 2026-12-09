<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'email', 'password', 'role', 'status', 'dosen_pa_id', 'kelompok_mabim_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    //relasi mahasiswa dengan dosen-pa
    public function dosenPa(): BelongsTo {
        return $this->belongsTo(User::class, 'dosen_pa_id');
    }

    //daftar mabim dosen pa
    public function mahasiswaBimbingan(): HasMany {
        return $this->hasMany(User::class, 'dosen_pa_id');
    }

    //relasi mahasiswa dengan aktivitas
    public function aktivitas(): HasMany {
        return $this->hasMany(Aktivitas::class, 'user_id');
    }

    //relasi mahasiswa dengan prestasi
    public function prestasi(): HasMany {
        return $this->hasMany(Prestasi::class, 'user_id');
    }

    public function kelompokMabim(): BelongsTo {
        return $this->belongsTo(KelompokMabim::class, 'kelompok_mabim_id');
    }
}
