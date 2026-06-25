<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductLot extends Model
{
    protected $fillable = ['product_id', 'lot_number', 'expiration_date', 'quantity'];

    protected $casts = ['expiration_date' => 'date'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function isExpired(): bool
    {
        return $this->expiration_date->isPast();
    }

    public function expiresWithinDays(int $days): bool
    {
        return $this->expiration_date->diffInDays(now()) <= $days && !$this->isExpired();
    }
}
