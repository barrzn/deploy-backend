<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'unit',
        'supply_mode',
        'storage_type',
        'stock_quantity',
        'min_order_qty',
        'preparation_time_minutes',
        'preorder_lead_time_hours',
        'image',
        'is_available',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'min_order_qty' => 'integer',
            'preparation_time_minutes' => 'integer',
            'preorder_lead_time_hours' => 'integer',
            'is_available' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    // Relasi: Product memiliki banyak OrderItems
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
