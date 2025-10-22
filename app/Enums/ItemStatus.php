<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum ItemStatus: string implements HasColor, HasIcon, HasLabel
{
    case Planned = 'planned';

    case Exited = 'exited';

    case Delivered = 'delivered';

    case Returned = 'returned';

    public function getLabel(): string
    {
        return match ($this) {
            self::Planned => 'Planned',
            self::Exited => 'Exited',
            self::Delivered => 'Delivered',
            self::Returned => 'Returned',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Planned => 'info',
            self::Exited, self::Delivered => 'warning',
            self::Returned => 'success',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Planned => 'heroicon-m-sparkles',
            self::Exited => 'heroicon-m-arrow-path',
            self::Delivered => 'heroicon-m-truck',
            self::Returned => 'heroicon-m-check-badge',
        };
    }
}
