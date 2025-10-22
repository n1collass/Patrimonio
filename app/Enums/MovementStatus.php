<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum MovementStatus: string implements HasColor, HasIcon, HasLabel
{
    case Planned = 'planned';

    case Exited = 'exited';

    case Delivered = 'delivered';

    case Completed = 'completed';

    public function getLabel(): string
    {
        return match ($this) {
            self::Planned => 'Planned',
            self::Exited => 'Exited',
            self::Delivered => 'Delivered',
            self::Completed => 'Completed',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Planned => 'info',
            self::Exited, self::Delivered => 'warning',
            self::Completed => 'success',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Planned => 'heroicon-m-sparkles',
            self::Exited => 'heroicon-m-arrow-path',
            self::Delivered => 'heroicon-m-truck',
            self::Completed => 'heroicon-m-check-badge',
        };
    }
}
