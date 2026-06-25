<?php

namespace App\Models;

use App\Enums\DeliveryStatus;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $fillable = [
        'order_id', 'repartidor_id', 'status', 'confirmation_photo_url',
        'delivery_notes', 'assigned_at', 'delivered_at', 'rating',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function order() { return $this->belongsTo(Order::class); }
    public function repartidor() { return $this->belongsTo(User::class, 'repartidor_id'); }

    public function getStatusEnumAttribute(): ?DeliveryStatus
    {
        return DeliveryStatus::tryFrom($this->status);
    }

    public function getStatusLabelAttribute(): string
    {
        $enum = DeliveryStatus::tryFrom($this->status);
        return $enum ? $enum->label() : $this->status;
    }
}
