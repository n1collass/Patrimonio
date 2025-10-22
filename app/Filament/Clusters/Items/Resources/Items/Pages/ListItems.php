<?php

namespace App\Filament\Clusters\Items\Resources\Items\Pages;

use App\Filament\Clusters\Items\Resources\Items\ItemResource;
use Filament\Actions\CreateAction;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Pages\ListRecords;

class ListItems extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = ItemResource::class;

    protected function getActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return ItemResource::getWidgets();
    }
}
