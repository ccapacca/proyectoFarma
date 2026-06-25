<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    protected $fillable = [
        'user_id', 'street', 'number', 'apartment', 'district', 'province', 'postal_code', 'is_favorite',
    ];

    protected $casts = ['is_favorite' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }

    public function getFullAddressAttribute(): string
    {
        $address = "{$this->street} {$this->number}";
        if ($this->apartment) $address .= ", Apt. {$this->apartment}";
        $address .= ", {$this->district}, {$this->province}";
        return $address;
    }
}
