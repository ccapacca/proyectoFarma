<?php

namespace App\Enums;

enum SalesAnalysisStatus: string
{
    case Pending   = 'pending';
    case Extracted = 'extracted';
    case Error     = 'error';

    public function label(): string
    {
        return match($this) {
            self::Pending   => 'En proceso',
            self::Extracted => 'Completado',
            self::Error     => 'Error',
        };
    }

    public static function validationRule(): string
    {
        return 'in:' . implode(',', array_column(self::cases(), 'value'));
    }
}
