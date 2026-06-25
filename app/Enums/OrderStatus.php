<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pendiente  = 'pendiente';
    case Procesando = 'procesando';
    case Despachado = 'despachado';
    case Entregado  = 'entregado';
    case Cancelado  = 'cancelado';

    public function label(): string
    {
        return match($this) {
            self::Pendiente  => 'Pendiente',
            self::Procesando => 'Procesando',
            self::Despachado => 'Despachado',
            self::Entregado  => 'Entregado',
            self::Cancelado  => 'Cancelado',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Pendiente  => 'yellow',
            self::Procesando => 'blue',
            self::Despachado => 'purple',
            self::Entregado  => 'green',
            self::Cancelado  => 'red',
        };
    }

    public function cancellable(): bool
    {
        return match($this) {
            self::Pendiente, self::Procesando => true,
            default                           => false,
        };
    }

    /** Valores aceptados en validación de formularios. */
    public static function validationRule(): string
    {
        return 'in:' . implode(',', array_column(self::cases(), 'value'));
    }
}
