<?php

namespace App\Enums;

enum UserStatus: string
{
    case Registrado      = 'registrado';
    case EmailVerificado = 'email_verificado';
    case Activo          = 'activo';
    case Suspendido      = 'suspendido';

    public function label(): string
    {
        return match($this) {
            self::Registrado      => 'Registrado',
            self::EmailVerificado => 'Email verificado',
            self::Activo          => 'Activo',
            self::Suspendido      => 'Suspendido',
        };
    }

    /** Statuses considerados activos para acceder al sistema. */
    public static function activeValues(): array
    {
        return [self::Activo->value, self::EmailVerificado->value];
    }

    public static function validationRule(): string
    {
        return 'in:' . implode(',', array_column(self::cases(), 'value'));
    }
}
