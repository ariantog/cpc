<?php

namespace App\Enums;

enum EventStatus: string
{
    case Draft = 'draft';
    case Registration = 'registration';
    case Live = 'live';
    case Finished = 'finished';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Registration => 'Registration open',
            self::Live => 'Live',
            self::Finished => 'Finished',
        };
    }
}