<?php

namespace App\Enum\Maintenance;

enum Task: string
{
    case OIL_CHANGE = 'oil_change';
    case TIRE_ROTATION = 'tire_rotation';
    case BRAKE_INSPECTION = 'brake_inspection';
    case BATTERY_CHECK = 'battery_check';
    case AIR_FILTER_REPLACEMENT = 'air_filter_replacement';

    public function label(): string
    {
        return match ($this) {
            self::OIL_CHANGE => 'Oil Change',
            self::TIRE_ROTATION => 'Tire Rotation',
            self::BRAKE_INSPECTION => 'Brake Inspection',
            self::BATTERY_CHECK => 'Battery Check',
            self::AIR_FILTER_REPLACEMENT => 'Air Filter Replacement',
        };
    }
}