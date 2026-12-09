<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'alamat',
        'no_telepon',
        'jenis_kelamin',
        'tanggal_lahir',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'tanggal_lahir' => 'date',
        ];
    }

    /**
     * Users memiliki banyak Infaq.
     */
    public function infaq(): HasMany
    {
        return $this->hasMany(Infaq::class, 'user_id');
    }

    /**
     * Users memiliki banyak TransaksiKeuangan melalui created_by.
     */
    public function transaksiKeuangan(): HasMany
    {
        return $this->hasMany(TransaksiKeuangan::class, 'created_by');
    }

    /**
     * Users memiliki banyak Kegiatan.
     */
    public function kegiatan(): HasMany
    {
        return $this->hasMany(Kegiatan::class, 'user_id');
    }

    /**
     * Users memiliki banyak PublikasiLaporanKeuangan.
     */
    public function publikasiLaporanKeuangan(): HasMany
    {
        return $this->hasMany(PublikasiLaporanKeuangan::class, 'user_id');
    }

    /**
     * Users memiliki banyak Pengumuman.
     */
    public function pengumuman(): HasMany
    {
        return $this->hasMany(Pengumuman::class, 'user_id');
    }

    /**
     * Users memiliki banyak LogAktivitas.
     */
    public function logAktivitas(): HasMany
    {
        return $this->hasMany(LogAktivitas::class, 'user_id');
    }

    /**
     * Users memiliki banyak Peminjaman sebagai peminjam.
     */
    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'user_id');
    }

    /**
     * Users memiliki relasi sebagai admin peminjaman (yang menyetujui/menolak).
     */
    public function peminjamanAdmin(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'admin_id');
    }

    /**
     * Users memiliki banyak PasskeyCredential.
     */
    public function passkeys(): HasMany
    {
        return $this->hasMany(PasskeyCredential::class, 'user_id');
    }

    /**
     * Users memiliki relasi sebagai petugas penyerahan peminjaman.
     */
    public function peminjamanDiserahkan(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'diserahkan_oleh');
    }
}
