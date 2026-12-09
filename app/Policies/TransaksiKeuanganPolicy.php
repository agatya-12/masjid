<?php

namespace App\Policies;

use App\Models\TransaksiKeuangan;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TransaksiKeuanganPolicy
{
    /**
     * Hanya admin yang dapat melihat seluruh riwayat transaksi keuangan masjid.
     */
    public function viewAny(User $user): Response
    {
        return $user->role === 'admin'
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mengakses data transaksi.');
    }

    /**
     * Admin dapat melihat transaksi mana pun; jamaah hanya dapat melihat transaksi dari infaq miliknya sendiri.
     */
    public function view(User $user, TransaksiKeuangan $transaksi): Response
    {
        if ($user->role === 'admin') {
            return Response::allow();
        }

        $infaq = $transaksi->infaq;
        if ($infaq && (int) $infaq->user_id === (int) $user->id) {
            return Response::allow();
        }

        return Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mengakses data transaksi ini.');
    }

    /**
     * Hanya admin yang dapat mencatat transaksi keuangan manual.
     */
    public function create(User $user): Response
    {
        return $user->role === 'admin'
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mencatat transaksi.');
    }

    /**
     * Hanya admin yang dapat mengubah transaksi keuangan manual.
     */
    public function update(User $user, TransaksiKeuangan $transaksi): Response
    {
        return $user->role === 'admin'
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mengubah data transaksi ini.');
    }
}
