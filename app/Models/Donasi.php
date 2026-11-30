<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donasi extends Model
{
    use HasFactory;

    public const PAYMENT_EXPIRY_HOURS = 24;

    protected $fillable = [
        'user_id',
        'kampanye_id',
        'jumlah_donasi',
        'metode_pembayaran',
        'status_pembayaran',
        'pesan',
        'anonim',
        'midtrans_order_id',
        'midtrans_snap_token',
        'midtrans_va_number',
        'midtrans_bill_code',
        'midtrans_payment_url',
        'midtrans_qr_url',
    ];

    public function isExpired(): bool
    {
        if (! in_array($this->status_pembayaran, ['menunggu', 'pending'], true) || $this->created_at === null) {
            return false;
        }

        return now()->greaterThanOrEqualTo($this->created_at->copy()->addHours(self::PAYMENT_EXPIRY_HOURS));
    }

    public static function expireOverdue(?int $userId = null): int
    {
        return static::query()
            ->when($userId !== null, fn ($query) => $query->where('user_id', $userId))
            ->whereIn('status_pembayaran', ['menunggu', 'pending'])
            ->where('created_at', '<=', now()->subHours(self::PAYMENT_EXPIRY_HOURS))
            ->update(['status_pembayaran' => 'gagal']);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kampanye()
    {
        return $this->belongsTo(Kampanye::class);
    }
}
