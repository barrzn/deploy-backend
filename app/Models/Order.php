<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    // Kolom yang dapat diisi langsung dari data pelanggan
    // Data transaksi dan harga ditentukan oleh backend
    protected $fillable = [
        'customer_name',
        'customer_phone',
        'customer_email',
        'fulfillment_type',
        'schedule_type',
        'delivery_address',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'confirmed_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    // Relasi: Order dimiliki oleh User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Order memiliki BookingSlot
    public function bookingSlot(): BelongsTo
    {
        return $this->belongsTo(BookingSlot::class);
    }

    // Relasi: Order memiliki banyak OrderItems
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relasi: Order memiliki banyak histori status
    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    // Relasi: Order memiliki banyak histori pembayaran
    public function paymentStatusHistories(): HasMany
    {
        return $this->hasMany(PaymentStatusHistory::class);
    }
}
