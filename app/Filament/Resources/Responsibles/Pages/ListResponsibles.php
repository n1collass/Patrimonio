<?php

namespace App\Filament\Resources\Responsibles\Pages;

use App\Filament\Resources\Responsibles\ResponsibleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListResponsibles extends ListRecords
{
    protected static string $resource = ResponsibleResource::class;

    protected function getActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
