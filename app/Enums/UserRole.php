<?php

namespace App\Enums;

enum UserRole: string
{
    case Cliente    = 'cliente';
    case Vendedor   = 'vendedor';
    case Repartidor = 'repartidor';
    case Admin      = 'admin';

    public function label(): string
    {
        return match($this) {
            self::Cliente    => 'Cliente',
            self::Vendedor   => 'Vendedor',
            self::Repartidor => 'Repartidor',
            self::Admin      => 'Administrador',
        };
    }

    public static function validationRule(): string
    {
        return 'in:' . implode(',', array_column(self::cases(), 'value'));
    }
}
