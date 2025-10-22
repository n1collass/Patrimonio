<?php

namespace App\Filament\Resources\Movements\Pages;

use App\Filament\Resources\Movements\MovementResource;
use Filament\Actions\CreateAction;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;

class ListMovements extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = MovementResource::class;

    protected function getActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return MovementResource::getWidgets();
    }

    public function getTabs(): array
    {
        return [
            null => Tab::make('All'),
            'planned' => Tab::make()->query(fn ($query) => $query->where('status', 'planned')),
            'exited' => Tab::make()->query(fn ($query) => $query->where('status', 'exited')),
            'delivered' => Tab::make()->query(fn ($query) => $query->where('status', 'delivered')),
            'completed' => Tab::make()->query(fn ($query) => $query->where('status', 'completed')),
        ];
    }
}
