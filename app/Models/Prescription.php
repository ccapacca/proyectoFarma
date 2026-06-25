<?php

namespace App\Models;

use App\Enums\PrescriptionStatus;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $fillable = [
        'user_id', 'doctor_name', 'doctor_license', 'prescription_date',
        'medications', 'dosage', 'prescription_image_url', 'status',
        'validation_notes', 'validated_by', 'validated_at',
    ];

    protected $casts = [
        'prescription_date' => 'date',
        'validated_at' => 'datetime',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function validator() { return $this->belongsTo(User::class, 'validated_by'); }

    public function getStatusEnumAttribute(): ?PrescriptionStatus
    {
        return PrescriptionStatus::tryFrom($this->status);
    }

    public function isValid(): bool    { return $this->status === PrescriptionStatus::Validada->value; }
    public function isPending(): bool  { return $this->status === PrescriptionStatus::Pendiente->value; }
    public function isRejected(): bool { return $this->status === PrescriptionStatus::Rechazada->value; }

    public function isExpired(): bool
    {
        return $this->prescription_date->diffInDays(now()) > 30;
    }

    public function getStatusLabelAttribute(): string
    {
        $enum = PrescriptionStatus::tryFrom($this->status);
        return $enum ? $enum->label() : $this->status;
    }
}
