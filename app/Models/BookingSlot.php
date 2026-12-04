<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BookingSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'slot_date',
        'start_time',
        'end_time',
        'fulfillment_type',
        'capacity',
        'reserved_count',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'slot_date' => 'date:Y-m-d',
            'capacity' => 'integer',
            'reserved_count' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    // Relasi: BookingSlot memiliki banyak Orders
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
