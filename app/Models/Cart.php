<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function getSubtotalAttribute(): float
    {
        return $this->items->sum(fn($item) => $item->price_at_time * $item->quantity);
    }

    public function getIgvAmountAttribute(): float
    {
        return round($this->subtotal * 0.18, 2);
    }

    public function getTotalAttribute(): float
    {
        return round($this->subtotal + $this->igv_amount, 2);
    }

    public function getItemCountAttribute(): int
    {
        return $this->items->sum('quantity');
    }

    public function requiresPrescription(): bool
    {
        return $this->items->contains(fn($item) => $item->product->requires_prescription);
    }
}
