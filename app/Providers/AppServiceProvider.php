<?php

namespace App\Providers;

use App\Models\Infaq;
use App\Models\PasskeyCredential;
use App\Models\Peminjaman;
use App\Models\PendaftaranKegiatan;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use App\Policies\InfaqPolicy;
use App\Policies\PasskeyCredentialPolicy;
use App\Policies\PeminjamanPolicy;
use App\Policies\PendaftaranKegiatanPolicy;
use App\Policies\TransaksiKeuanganPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Infaq::class, InfaqPolicy::class);
        Gate::policy(Peminjaman::class, PeminjamanPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(TransaksiKeuangan::class, TransaksiKeuanganPolicy::class);
        Gate::policy(PendaftaranKegiatan::class, PendaftaranKegiatanPolicy::class);
        Gate::policy(PasskeyCredential::class, PasskeyCredentialPolicy::class);
    }
}
