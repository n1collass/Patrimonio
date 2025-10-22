<?php

namespace App\Filament\Clusters\Items\Resources\Items\Widgets;

use App\Filament\Clusters\Items\Resources\Items\Pages\ListItems;
use Filament\Widgets\Concerns\InteractsWithPageTable;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ItemStats extends BaseWidget
{
    use InteractsWithPageTable;

    protected ?string $pollingInterval = null;

    protected function getTablePage(): string
    {
        return ListItems::class;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Total Items', $this->getPageTableQuery()->count()),
        ];
    }
}
