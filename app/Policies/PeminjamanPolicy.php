<?php

namespace App\Policies;

use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PeminjamanPolicy
{
    /**
     * Hanya admin yang dapat melihat daftar seluruh peminjaman.
     */
    public function viewAny(User $user): Response
    {
        return $user->role === 'admin'
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mengakses data ini.');
    }

    /**
     * Jamaah hanya dapat melihat pengajuan peminjaman miliknya sendiri; admin dapat melihat semua.
     */
    public function view(User $user, Peminjaman $peminjaman): Response
    {
        return ($user->role === 'admin' || (int) $peminjaman->user_id === (int) $user->id)
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mengakses data peminjaman ini.');
    }

    /**
     * Pengguna yang terautentikasi dapat mengajukan peminjaman atas nama dirinya sendiri.
     */
    public function create(User $user): Response
    {
        return Response::allow();
    }

    /**
     * Jamaah hanya dapat mengubah pengajuan peminjaman miliknya sendiri.
     */
    public function update(User $user, Peminjaman $peminjaman): Response
    {
        return (int) $peminjaman->user_id === (int) $user->id
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mengubah data peminjaman ini.');
    }

    /**
     * Jamaah hanya dapat membatalkan/menghapus pengajuan peminjaman miliknya sendiri.
     */
    public function delete(User $user, Peminjaman $peminjaman): Response
    {
        return (int) $peminjaman->user_id === (int) $user->id
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk menghapus data peminjaman ini.');
    }

    /**
     * Hanya admin yang dapat menyetujui, menolak, menyerahkan, dan memproses pengembalian.
     */
    public function manage(User $user): Response
    {
        return $user->role === 'admin'
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mengelola peminjaman ini.');
    }
}
