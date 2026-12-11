<?php

namespace App\Models;

use App\Services\Payment\PaymentMethods;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TicketOrder extends Model
{
    public const PAYMENT_MINUTES = 15;

    protected $fillable = [
        'name', 'contact', 'visit_date', 'adult_qty', 'child_qty', 'unit_price', 'total',
        'payment_method', 'payment_status', 'payment_data', 'gateway_ref', 'expires_at', 'paid_at', 'checked_in_at',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'payment_data' => 'array',
            'expires_at' => 'datetime',
            'paid_at' => 'datetime',
            'checked_in_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (TicketOrder $order) {
            $order->public_id ??= (string) Str::uuid();
            $order->order_code ??= static::uniqueCode('T-', 4, 'order_code');
        });
    }

    public static function uniqueCode(string $prefix, int $digits, string $column): string
    {
        do {
            $code = $prefix.str_pad((string) random_int(0, 10 ** $digits - 1), $digits, '0', STR_PAD_LEFT);
        } while (static::query()->where($column, $code)->exists());

        return $code;
    }

    public function getRouteKeyName(): string
    {
        return 'public_id';
    }

    public function quantity(): int
    {
        return $this->adult_qty + $this->child_qty;
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isClosed(): bool
    {
        return in_array($this->payment_status, ['expired', 'cancelled'], true);
    }

    /** Tandai kedaluwarsa bila waktu bayar sudah habis (dicek saat halaman dibuka). */
    public function expireIfOverdue(): void
    {
        if (in_array($this->payment_status, ['unpaid', 'pending'], true) && $this->expires_at?->isPast()) {
            $this->update(['payment_status' => 'expired']);
        }
    }

    public function markPaid(): void
    {
        if ($this->isPaid()) {
            return;
        }
        $this->forceFill([
            'payment_status' => 'paid',
            'paid_at' => now(),
            'ticket_code' => static::uniqueCode('KMB-', 4, 'ticket_code'),
        ])->save();
    }

    public function methodInfo(): ?array
    {
        return PaymentMethods::find($this->payment_method);
    }

    public function statusLabel(): array
    {
        return match (true) {
            $this->checked_in_at !== null => ['Sudah dipakai', 'green'],
            $this->payment_status === 'paid' => ['Lunas', 'green'],
            $this->payment_status === 'expired' => ['Kedaluwarsa', 'red'],
            $this->payment_status === 'cancelled' => ['Dibatalkan', 'red'],
            default => ['Menunggu', 'amber'],
        };
    }
}
