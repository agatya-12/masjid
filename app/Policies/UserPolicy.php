<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /**
     * Hanya admin yang dapat melihat daftar seluruh pengguna.
     */
    public function viewAny(User $authUser): Response
    {
        return $authUser->role === 'admin'
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mengakses daftar pengguna.');
    }

    /**
     * Pengguna hanya dapat melihat profil miliknya sendiri, atau admin.
     */
    public function view(User $authUser, User $targetUser): Response
    {
        return ($authUser->role === 'admin' || (int) $authUser->id === (int) $targetUser->id)
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mengakses profil pengguna ini.');
    }

    /**
     * Hanya admin yang dapat membuat pengguna baru melalui panel admin.
     */
    public function create(User $authUser): Response
    {
        return $authUser->role === 'admin'
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk menambah pengguna.');
    }

    /**
     * Pengguna hanya dapat memperbarui profil miliknya sendiri, atau admin.
     */
    public function update(User $authUser, User $targetUser): Response
    {
        return ($authUser->role === 'admin' || (int) $authUser->id === (int) $targetUser->id)
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk mengubah profil pengguna ini.');
    }

    /**
     * Hanya admin yang dapat menghapus pengguna lain.
     */
    public function delete(User $authUser, User $targetUser): Response
    {
        return $authUser->role === 'admin'
            ? Response::allow()
            : Response::deny('Akses ditolak. Anda tidak memiliki izin untuk menghapus pengguna ini.');
    }
}
