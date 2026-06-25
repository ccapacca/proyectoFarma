<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id', 'order_number', 'status', 'subtotal', 'igv_amount',
        'total', 'payment_method', 'mercadopago_payment_id', 'shipping_address', 'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'igv_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class);
    }

    public function salesAnalysis()
    {
        return $this->hasOne(SalesAnalysis::class);
    }

    /** Devuelve el enum tipado sin afectar $this->status (string) en vistas Blade. */
    public function getStatusEnumAttribute(): ?OrderStatus
    {
        return OrderStatus::tryFrom($this->status);
    }

    public static function generateOrderNumber(): string
    {
        return 'DV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    }

    public function getStatusLabelAttribute(): string
    {
        $enum = OrderStatus::tryFrom($this->status);
        return $enum ? $enum->label() : $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        $enum = OrderStatus::tryFrom($this->status);
        return $enum ? $enum->color() : 'gray';
    }

    public function canBeCancelled(): bool
    {
        $enum = OrderStatus::tryFrom($this->status);
        return $enum?->cancellable() ?? false;
    }
}
