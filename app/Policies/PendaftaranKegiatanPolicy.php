<?php

namespace App\Policies;

use App\Models\PendaftaranKegiatan;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PendaftaranKegiatanPolicy
{
    /**
     * Hanya admin yang dapat melihat seluruh pendaftar kegiatan.
     */
    public function viewAny(User $user): Response
    {
        return $user->role === 'admin'
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mengakses data pendaftaran.');
    }

    /**
     * Pemilik pendaftaran atau admin dapat melihat detail pendaftaran.
     */
    public function view(User $user, PendaftaranKegiatan $pendaftaran): Response
    {
        return ($user->role === 'admin' || ($pendaftaran->user_id !== null && (int) $pendaftaran->user_id === (int) $user->id))
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mengakses data pendaftaran ini.');
    }

    /**
     * Pemilik pendaftaran atau admin dapat membatalkan/menghapus pendaftaran.
     */
    public function delete(User $user, PendaftaranKegiatan $pendaftaran): Response
    {
        return ($user->role === 'admin' || ($pendaftaran->user_id !== null && (int) $pendaftaran->user_id === (int) $user->id))
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk menghapus data pendaftaran ini.');
    }
}
