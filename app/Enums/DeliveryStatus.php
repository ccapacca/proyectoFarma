<?php

namespace App\Enums;

enum DeliveryStatus: string
{
    case Pendiente  = 'pendiente';
    case Asignado   = 'asignado';
    case EnTransito = 'en_transito';
    case Entregado  = 'entregado';
    case Fallo      = 'fallo';

    public function label(): string
    {
        return match($this) {
            self::Pendiente  => 'Pendiente',
            self::Asignado   => 'Asignado',
            self::EnTransito => 'En Tránsito',
            self::Entregado  => 'Entregado',
            self::Fallo      => 'Falló',
        };
    }

    public static function validationRule(): string
    {
        return 'in:' . implode(',', array_column(self::cases(), 'value'));
    }
}
