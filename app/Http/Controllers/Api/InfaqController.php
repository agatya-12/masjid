<?php

namespace App\Http\Controllers\Api;

use App\Models\Infaq;
use App\Models\KategoriKeuangan;
use App\Models\TransaksiKeuangan;
use App\Services\ActivityLogger;
use App\Services\PaymentGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class InfaqController extends BaseApiController
{

    /**
     * AD 3: Jamaah mengajukan infaq online — status awal pending & mengembalikan instruksi pembayaran (QRIS / VA / E-Wallet).
     */
    public function store(Request $request, PaymentGatewayService $paymentGateway): JsonResponse
    {
        $validated = $request->validate([
            'jumlah'            => ['required', 'numeric', 'min:1000'],
            'metode_pembayaran' => ['required', 'string', 'max:50'],
        ]);

        $kodePembayaran = 'INF-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(6));

        $infaq = Infaq::create([
            'user_id'           => $request->user()->id,
            'jumlah'            => $validated['jumlah'],
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'kode_pembayaran'   => $kodePembayaran,
            'status'            => 'pending',
            'tanggal_infaq'     => now(),
        ]);

        $instruksi = $paymentGateway->createPaymentInstruction($infaq);

        if (! empty($instruksi['snap_token']) || ! empty($instruksi['redirect_url'])) {
            $infaq->update([
                'snap_token' => $instruksi['snap_token'] ?? null,
                'redirect_url' => $instruksi['redirect_url'] ?? null,
            ]);
            $infaq->refresh();
        }

        ActivityLogger::log(
            $request->user()->id,
            'Mengajukan infaq online (menunggu pembayaran)',
            'infaq',
            $infaq->id,
            "Nominal: {$infaq->jumlah}, Kode: {$infaq->kode_pembayaran}"
        );

        return $this->successResponse([
            'infaq'                => $infaq,
            'instruksi_pembayaran' => $instruksi,
        ], 'Instruksi pembayaran infaq berhasil dibuat. Silakan selesaikan pembayaran.', 201);
    }

    /**
     * Konfirmasi pembayaran infaq oleh jamaah setelah menyelesaikan QRIS / Transfer / E-Wallet / Midtrans Snap.
     */
    public function konfirmasi(Request $request, int $id, PaymentGatewayService $paymentGateway): JsonResponse
    {
        $existing = Infaq::find($id);
        if (! $existing) {
            return $this->errorResponse('Data infaq tidak ditemukan.', 404);
        }

        Gate::forUser($request->user())->authorize('confirm', $existing);

        if ($existing->status === 'berhasil') {
            return $this->successResponse(['infaq' => $existing], 'Alhamdulillah, pembayaran infaq Anda berhasil dikonfirmasi.');
        }

        if (in_array($existing->status, ['gagal', 'kedaluwarsa'], true)) {
            return $this->errorResponse('Pembayaran infaq ini sudah gagal atau kedaluwarsa.', 422);
        }

        // Jika menggunakan Midtrans dan transaksi punya snap_token, verifikasi status asli ke Midtrans API.
        if ($paymentGateway->usesMidtrans() && ! empty($existing->snap_token)) {
            $check = $paymentGateway->checkTransactionStatus($existing->kode_pembayaran);
            if ($check['status'] === 'pending') {
                return $this->successResponse([
                    'infaq' => $existing,
                    'payment_status' => 'pending',
                ], 'Pembayaran masih menunggu penyelesaian di Midtrans.');
            }
            if (in_array($check['status'], ['gagal', 'kedaluwarsa'], true)) {
                $existing->update(['status' => $check['status']]);
                return $this->errorResponse('Pembayaran infaq gagal atau kedaluwarsa di Midtrans.', 422);
            }
        }

        $result = DB::transaction(function () use ($request, $id) {
            $infaq = Infaq::where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->find($id);

            if (! $infaq) {
                return ['status' => 'not_found'];
            }

            if ($infaq->status === 'berhasil') {
                return ['status' => 'already_paid', 'infaq' => $infaq];
            }

            if (in_array($infaq->status, ['gagal', 'kedaluwarsa'], true)) {
                return ['status' => 'invalid_state', 'infaq' => $infaq];
            }

            $kategori = KategoriKeuangan::firstOrCreate(
                ['nama_kategori' => 'Infaq Digital & Transfer'],
                [
                    'jenis'      => 'pemasukan',
                    'keterangan' => 'Penerimaan infaq via QRIS dan transfer perbankan',
                ]
            );

            $transaksi = TransaksiKeuangan::create([
                'kategori_id' => $kategori->id,
                'created_by'  => $request->user()->id,
                'kegiatan_id' => null,
                'jumlah'      => $infaq->jumlah,
                'tanggal'     => now()->toDateString(),
                'keterangan'  => "Infaq online ({$infaq->metode_pembayaran}) - {$infaq->kode_pembayaran}",
            ]);

            $infaq->update([
                'status'       => 'berhasil',
                'transaksi_id' => $transaksi->id,
            ]);

            ActivityLogger::log(
                $request->user()->id,
                'Berhasil mengonfirmasi pembayaran infaq online',
                'infaq',
                $infaq->id,
                "Nominal: {$infaq->jumlah}, Kode: {$infaq->kode_pembayaran}"
            );

            return ['status' => 'confirmed', 'infaq' => $infaq->fresh()];
        });

        if ($result['status'] === 'not_found') {
            return $this->errorResponse('Data infaq tidak ditemukan.', 404);
        }

        if ($result['status'] === 'invalid_state') {
            return $this->errorResponse('Pembayaran infaq ini sudah gagal atau kedaluwarsa.', 422);
        }

        return $this->successResponse([
            'infaq' => $result['infaq'],
        ], 'Alhamdulillah, pembayaran infaq Anda berhasil dikonfirmasi.');
    }

    /**
     * AD 3: Webhook Callback dari Payment Gateway.
     */
    public function callback(Request $request, PaymentGatewayService $paymentGateway): JsonResponse
    {
        $signature = $request->header('X-Callback-Signature') ?? $request->input('signature');
        $payload = $request->all();

        if (! $paymentGateway->verifyCallback($payload, $signature)) {
            return $this->errorResponse('Callback tidak valid dan diabaikan.', 400);
        }

        $normalized = $paymentGateway->normalizeCallbackPayload($payload);

        $validated = validator($normalized, [
            'kode_pembayaran' => ['required', 'string'],
            'status' => ['required', Rule::in(['pending', 'berhasil', 'gagal', 'kedaluwarsa'])],
        ])->validate();

        $result = DB::transaction(function () use ($validated) {
            $infaq = Infaq::where('kode_pembayaran', $validated['kode_pembayaran'])
                ->lockForUpdate()
                ->first();

            if (! $infaq) {
                return ['status' => 'not_found'];
            }

            // Jika sudah berstatus final, abaikan callback (idempotent)
            if (in_array($infaq->status, ['berhasil', 'gagal', 'kedaluwarsa'], true)) {
                return ['status' => 'already_final', 'infaq' => $infaq];
            }

            if ($validated['status'] === 'pending') {
                return ['status' => 'kept_pending', 'infaq' => $infaq];
            }

            if ($validated['status'] === 'berhasil') {
                $kategori = KategoriKeuangan::firstOrCreate(
                    ['nama_kategori' => 'Infaq Digital & Transfer'],
                    [
                        'jenis' => 'pemasukan',
                        'keterangan' => 'Penerimaan infaq via QRIS dan transfer perbankan',
                    ]
                );

                $transaksi = TransaksiKeuangan::create([
                    'kategori_id' => $kategori->id,
                    'created_by' => null,
                    'kegiatan_id' => null,
                    'jumlah' => $infaq->jumlah,
                    'tanggal' => now()->toDateString(),
                    'keterangan' => "Infaq online berhasil ({$infaq->metode_pembayaran}) - {$infaq->kode_pembayaran}",
                ]);

                $infaq->update([
                    'status' => 'berhasil',
                    'transaksi_id' => $transaksi->id,
                ]);

                ActivityLogger::log(
                    $infaq->user_id,
                    'Infaq online berhasil dikonfirmasi oleh gateway',
                    'infaq',
                    $infaq->id,
                    "Transaksi pemasukan #{$transaksi->id} dibuat otomatis."
                );

                return ['status' => 'updated', 'infaq' => $infaq->fresh('transaksiKeuangan')];
            }

            $infaq->update(['status' => $validated['status']]);

            ActivityLogger::log(
                $infaq->user_id,
                "Status infaq berubah menjadi {$validated['status']}",
                'infaq',
                $infaq->id
            );

            return ['status' => 'updated', 'infaq' => $infaq->fresh()];
        });

        if ($result['status'] === 'not_found') {
            return $this->errorResponse('Data infaq tidak ditemukan.', 404);
        }

        if ($result['status'] === 'already_final') {
            return $this->successResponse($result['infaq'], 'Infaq sudah berstatus final, callback diabaikan.');
        }

        if ($result['status'] === 'kept_pending') {
            return $this->successResponse($result['infaq'], 'Belum ada hasil akhir, status tetap pending.');
        }

        return $this->successResponse($result['infaq'], 'Callback pembayaran berhasil diproses.');
    }

    /**
     * Simulasi callback khusus environment local/testing untuk demo UI.
     */
    public function simulateCallback(Request $request): JsonResponse
    {
        if (! app()->environment(['local', 'testing'])) {
            return $this->errorResponse('Fitur simulasi hanya tersedia di mode local.', 403);
        }

        $validated = $request->validate([
            'kode_pembayaran' => ['required', 'string'],
            'status' => ['required', Rule::in(['pending', 'berhasil', 'gagal', 'kedaluwarsa'])],
        ]);

        $signature = $this->paymentGateway->generateSignature($validated['kode_pembayaran'], $validated['status']);
        $request->headers->set('X-Callback-Signature', $signature);

        return $this->callback($request);
    }

    /**
     * AD 19: Melihat daftar riwayat infaq milik user yang login.
     */
    public function riwayat(Request $request): JsonResponse
    {
        $infaqList = Infaq::where('user_id', $request->user()->id)
            ->orderByDesc('tanggal_infaq')
            ->paginate($this->boundedPerPage($request));

        return $this->successResponse($infaqList, 'Daftar riwayat infaq berhasil diambil.');
    }

    /**
     * AD 19: Melihat detail satu data infaq milik user yang login.
     */
    public function detail(Request $request, int $id): JsonResponse
    {
        $infaq = Infaq::find($id);

        if (! $infaq) {
            return $this->errorResponse('Data infaq tidak ditemukan.', 404);
        }

        Gate::forUser($request->user())->authorize('view', $infaq);

        return $this->successResponse([
            'id' => $infaq->id,
            'jumlah' => $infaq->jumlah,
            'tanggal_infaq' => $infaq->tanggal_infaq,
            'metode_pembayaran' => $infaq->metode_pembayaran,
            'kode_pembayaran' => $infaq->kode_pembayaran,
            'status' => $infaq->status,
            'transaksi_id' => $infaq->transaksi_id,
        ], 'Detail infaq berhasil diambil.');
    }

    /**
     * Admin: Pantau infaq jamaah, ringkasan, tren 7 hari, persentase status, dan filter.
     */
    public function adminIndex(Request $request): JsonResponse
    {
        Gate::forUser($request->user())->authorize('viewAny', Infaq::class);

        $query = Infaq::with('user:id,name,email')->orderByDesc('tanggal_infaq');

        if ($request->filled('status') && in_array($request->string('status')->toString(), ['pending', 'berhasil', 'gagal', 'kedaluwarsa'], true)) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->string('metode_pembayaran')->toString());
        }

        if ($request->filled('periode')) {
            $periode = $request->string('periode')->toString();
            if ($periode === 'hari_ini') {
                $query->whereDate('tanggal_infaq', now()->toDateString());
            } elseif ($periode === '7_hari') {
                $query->whereDate('tanggal_infaq', '>=', now()->subDays(6)->toDateString());
            } elseif ($periode === '30_hari') {
                $query->whereDate('tanggal_infaq', '>=', now()->subDays(29)->toDateString());
            }
        }

        if ($request->filled('search')) {
            $search = $this->escapeLike($request->string('search')->toString());
            $query->where(function ($q) use ($search) {
                $q->where('kode_pembayaran', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $totalSemua = Infaq::count();
        $berhasilCount = Infaq::where('status', 'berhasil')->count();
        $pendingCount = Infaq::where('status', 'pending')->count();
        $gagalCount = Infaq::where('status', 'gagal')->count();
        $kedaluwarsaCount = Infaq::where('status', 'kedaluwarsa')->count();
        $totalNominalBerhasil = (float) Infaq::where('status', 'berhasil')->sum('jumlah');

        $hariCount = max(3, min(30, $request->integer('hari', 7)));
        $trenHari = [];
        for ($i = $hariCount - 1; $i >= 0; $i--) {
            $hari = now()->subDays($i);
            $totalHari = (float) Infaq::where('status', 'berhasil')
                ->whereDate('tanggal_infaq', $hari->toDateString())
                ->sum('jumlah');

            $trenHari[] = [
                'tanggal' => $hari->toDateString(),
                'hari' => $hari->translatedFormat('D'),
                'total' => $totalHari,
            ];
        }

        $persen = fn (int $count): float => $totalSemua > 0 ? round(($count / $totalSemua) * 100, 1) : 0.0;

        return $this->successResponse([
            'ringkasan' => [
                'total_semua' => $totalSemua,
                'total_infaq_berhasil' => $totalNominalBerhasil,
                'jumlah_berhasil' => $berhasilCount,
                'jumlah_pending' => $pendingCount,
                'jumlah_gagal' => $gagalCount,
                'jumlah_kedaluwarsa' => $kedaluwarsaCount,
                'jumlah_gagal_kedaluwarsa' => $gagalCount + $kedaluwarsaCount,
            ],
            'persentase_status' => [
                'berhasil' => $persen($berhasilCount),
                'pending' => $persen($pendingCount),
                'gagal' => $persen($gagalCount),
                'kedaluwarsa' => $persen($kedaluwarsaCount),
            ],
            'tren_7_hari' => $trenHari,
            'infaq' => $query->paginate($this->boundedPerPage($request)),
        ], 'Data monitoring infaq admin berhasil diambil.');
    }
}
