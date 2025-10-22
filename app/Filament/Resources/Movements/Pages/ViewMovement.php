<?php

namespace App\Filament\Resources\Movements\Pages;

use App\Models\Movement;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\Movements\MovementResource;

class ViewMovement extends ViewRecord
{
    protected static string $resource = MovementResource::class;
    protected static string $model = Movement::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}