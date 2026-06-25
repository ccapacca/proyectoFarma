<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'phone', 'password', 'role', 'status', 'email_verified_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool      { return $this->role === UserRole::Admin->value; }
    public function isVendedor(): bool   { return $this->role === UserRole::Vendedor->value; }
    public function isRepartidor(): bool { return $this->role === UserRole::Repartidor->value; }
    public function isCliente(): bool    { return $this->role === UserRole::Cliente->value; }

    public function hasRole(string|array $roles): bool
    {
        return is_string($roles) ? $this->role === $roles : in_array($this->role, $roles);
    }

    public function isActive(): bool
    {
        return in_array($this->status, UserStatus::activeValues());
    }

    public function cart() { return $this->hasOne(Cart::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function prescriptions() { return $this->hasMany(Prescription::class); }
    public function aiConversations() { return $this->hasMany(AiConversation::class); }
    public function addresses() { return $this->hasMany(UserAddress::class); }
    public function deliveries() { return $this->hasMany(Delivery::class, 'repartidor_id'); }
}
