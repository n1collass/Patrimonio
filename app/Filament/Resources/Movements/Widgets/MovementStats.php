<?php

namespace App\Filament\Resources\Movements\Widgets;

use App\Filament\Resources\Movements\Pages\ListMovements;
use App\Models\Movement;
use Filament\Widgets\Concerns\InteractsWithPageTable;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class MovementStats extends BaseWidget
{
    use InteractsWithPageTable;

    protected ?string $pollingInterval = null;

    protected function getTablePage(): string
    {
        return ListMovements::class;
    }

    protected function getStats(): array
    {
        $movementData = Trend::model(Movement::class)
            ->between(
                start: now()->subYear(),
                end: now(),
            )
            ->perMonth()
            ->count();

        return [
            Stat::make('Movements', $this->getPageTableQuery()->count())
                ->chart(
                    $movementData
                        ->map(fn (TrendValue $value) => $value->aggregate)
                        ->toArray()
                ),
            Stat::make('Open Movements', $this->getPageTableQuery()->whereIn('status', ['planned', 'exited'])->count()),
        ];
    }
}
