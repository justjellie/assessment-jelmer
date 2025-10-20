<?php

namespace App\Enum\Vehicle;

enum Make: string
{
    case MAZDA      = 'mazda';
    case FORD       = 'ford';
    case CHEVROLET  = 'chevrolet';
    case HONDA      = 'honda';
    case NISSAN     = 'nissan';
    case BMW        = 'bmw';
    case MERCEDES   = 'mercedes';
    case AUDI       = 'audi';
    case VOLKSWAGEN = 'volkswagen';
    case HYUNDAI    = 'hyundai';

    public function label(): string
    {
        return match ($this) {
            self::MAZDA => 'Mazda',
            self::FORD => 'Ford',
            self::CHEVROLET => 'Chevrolet',
            self::HONDA => 'Honda',
            self::NISSAN => 'Nissan',
            self::BMW => 'BMW',
            self::MERCEDES => 'Mercedes-Benz',
            self::AUDI => 'Audi',
            self::VOLKSWAGEN => 'Volkswagen',
            self::HYUNDAI => 'Hyundai',
        };
    }
}