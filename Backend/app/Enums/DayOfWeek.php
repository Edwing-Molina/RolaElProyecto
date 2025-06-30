<?php

namespace App\Enums;

enum DayOfWeek: string
{
    case Lunes = 'Lunes';
    case Martes = 'Martes';
    case Miercoles = 'Miercoles';
    case Jueves = 'Jueves';
    case Viernes = 'Viernes';
    case Sabado = 'Sabado';
    case Domingo = 'Domingo';

    public static function toArray(): array
    {
        return array_column(self::cases(), 'value');
    }
}