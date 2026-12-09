<?php

namespace App\Policies;

use App\Models\PasskeyCredential;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PasskeyCredentialPolicy
{
    /**
     * Pengguna yang terautentikasi dapat melihat daftar Passkey miliknya sendiri.
     */
    public function viewAny(User $user): Response
    {
        return Response::allow();
    }

    /**
     * Hanya pemilik credential yang dapat melihat detail Passkey miliknya.
     */
    public function view(User $user, PasskeyCredential $passkey): Response
    {
        return (int) $passkey->user_id === (int) $user->id
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mengakses Passkey ini.');
    }

    /**
     * Pengguna yang terautentikasi dapat mendaftarkan Passkey untuk akunnya sendiri.
     */
    public function create(User $user): Response
    {
        return Response::allow();
    }

    /**
     * Hanya pemilik credential yang dapat mengubah nama perangkat Passkey miliknya.
     */
    public function update(User $user, PasskeyCredential $passkey): Response
    {
        return (int) $passkey->user_id === (int) $user->id
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mengubah Passkey ini.');
    }

    /**
     * Hanya pemilik credential yang dapat menghapus Passkey miliknya.
     */
    public function delete(User $user, PasskeyCredential $passkey): Response
    {
        return (int) $passkey->user_id === (int) $user->id
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk menghapus Passkey ini.');
    }
}
