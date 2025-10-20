<?php

namespace App\Enum\Maintenance;

enum Status: string
{
    case SCHEDULED = 'scheduled';
    case PENDING = 'pending';
    case IN_PROGRESS = 'in_progress';
    case AWAITING_PARTS = 'awaiting_parts';
    case ON_HOLD = 'on_hold';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::SCHEDULED     => 'Scheduled',
            self::PENDING       => 'Pending',
            self::IN_PROGRESS   => 'In progress',
            self::AWAITING_PARTS=> 'Awaiting parts',
            self::ON_HOLD       => 'On hold',
            self::COMPLETED     => 'Completed',
            self::CANCELLED     => 'Cancelled',
        };
    }

    public function colorCode(): string
    {
        return match ($this) {
            self::SCHEDULED      => '#0B537B',
            self::PENDING        => '#808080',
            self::IN_PROGRESS    => '#FFA500',
            self::AWAITING_PARTS => '#800080',
            self::ON_HOLD        => '#FFFF00',
            self::COMPLETED      => '#008000',
            self::CANCELLED      => '#FF0000',
        };
    }
}