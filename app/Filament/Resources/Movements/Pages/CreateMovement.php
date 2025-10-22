<?php

namespace App\Filament\Resources\Movements\Pages;

use App\Filament\Resources\Movements\MovementResource;
use App\Filament\Resources\Movements\Schemas\MovementForm;
use App\Models\Movement;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\CreateRecord\Concerns\HasWizard;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Wizard\Step;

class CreateMovement extends CreateRecord
{
    use HasWizard;

    protected static string $resource = MovementResource::class;

    /**
     * @return array<Step>
     */
    protected function getSteps(): array
    {
        return [
            Step::make('Movement Details')
                ->schema([
                    Section::make()
                        ->schema(MovementForm::getDetailsComponents())
                        ->columns(),
                ]),

            Step::make('Movement Items')
                ->schema([
                    Section::make()
                        ->schema([MovementForm::getItemsRepeater()]),
                ]),
        ];
    }

    protected function afterCreate(): void
    {
        /** @var Movement $movement */
        $movement = $this->record;

        /** @var User $user */
        $user = auth()->user();

        Notification::make()
            ->title('New movement')
            ->icon('heroicon-o-shopping-bag')
            ->body("**{$movement->customer?->name} movemented {$movement->items->count()} products.**")
            ->actions([
                Action::make('View')
                    ->url(MovementResource::getUrl('edit', ['record' => $movement])),
            ])
            ->sendToDatabase($user);
    }
}
