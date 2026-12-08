<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Infaq extends Model
{
    use HasFactory;

    protected $table = 'infaq';

    protected $fillable = [
        'user_id',
        'transaksi_id',
        'jumlah',
        'metode_pembayaran',
        'kode_pembayaran',
        'snap_token',
        'redirect_url',
        'status',
        'tanggal_infaq',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'tanggal_infaq' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function transaksiKeuangan(): BelongsTo
    {
        return $this->belongsTo(TransaksiKeuangan::class, 'transaksi_id');
    }
}
