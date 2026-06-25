<?php

namespace App\Enums;

enum PrescriptionStatus: string
{
    case Pendiente = 'pendiente';
    case Validada  = 'validada';
    case Rechazada = 'rechazada';

    public function label(): string
    {
        return match($this) {
            self::Pendiente => 'Pendiente de validación',
            self::Validada  => 'Validada',
            self::Rechazada => 'Rechazada',
        };
    }

    public static function validationRule(): string
    {
        return 'in:' . implode(',', array_column(self::cases(), 'value'));
    }
}
