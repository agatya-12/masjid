<?php

namespace App\Policies;

use App\Models\Infaq;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class InfaqPolicy
{
    /**
     * Hanya admin yang dapat melihat daftar seluruh infaq jamaah.
     */
    public function viewAny(User $user): Response
    {
        return $user->role === 'admin'
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mengakses data ini.');
    }

    /**
     * Pengguna hanya dapat melihat detail infaq miliknya sendiri, atau admin.
     */
    public function view(User $user, Infaq $infaq): Response
    {
        return ($user->role === 'admin' || (int) $infaq->user_id === (int) $user->id)
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mengakses data infaq ini.');
    }

    /**
     * Pengguna yang terautentikasi dapat membuat pengajuan infaq atas nama dirinya sendiri.
     */
    public function create(User $user): Response
    {
        return Response::allow();
    }

    /**
     * Hanya pemilik infaq yang dapat mengonfirmasi pembayaran infaq miliknya.
     */
    public function confirm(User $user, Infaq $infaq): Response
    {
        return (int) $infaq->user_id === (int) $user->id
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mengonfirmasi data infaq ini.');
    }
}
