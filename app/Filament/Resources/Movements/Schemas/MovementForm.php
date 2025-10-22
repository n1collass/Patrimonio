<?php

namespace App\Filament\Resources\Movements\Schemas;

use App\Models\Item;
use App\Models\Movement;
use App\Enums\ItemStatus;
use Squire\Models\Currency;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use App\Enums\MovementStatus;
use App\Forms\Components\AddressForm;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Component;
use Filament\Forms\Components\ToggleButtons;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Components\Repeater\TableColumn;
use App\Filament\Clusters\Items\Resources\Items\ItemResource;

class MovementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make()
                            ->schema(static::getDetailsComponents())
                            ->columns(2),

                        Section::make('Movement items')
                            ->afterHeader([
                                Action::make('reset')
                                    ->modalHeading('Are you sure?')
                                    ->modalDescription('All existing items will be removed from the movement.')
                                    ->requiresConfirmation()
                                    ->color('danger')
                                    ->action(fn (Set $set) => $set('items', [])),
                            ])
                            ->schema([
                                static::getItemsRepeater(),
                            ]),
                        ]),

                Section::make()
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Movement date')
                            ->state(fn (Movement $record): ?string => $record->created_at?->diffForHumans()),

                        TextEntry::make('updated_at')
                            ->label('Last modified at')
                            ->state(fn (Movement $record): ?string => $record->updated_at?->diffForHumans()),
                    ])
                    ->hidden(fn (?Movement $record) => $record === null),
                    ])
                ->columns(1);
    }

    /**
     * @return array<Component>
     */
    public static function getDetailsComponents(): array
    {
        return [
            TextInput::make('name')
                ->required()
                ->columnSpanFull(),

            TextInput::make('number')
                ->default('MOV-' . random_int(10000, 99999))
                ->disabled()
                ->dehydrated()
                ->required()
                ->maxLength(32)
                ->unique(Movement::class, 'number', ignoreRecord: true),

            Select::make('responsible_id')
                ->relationship('responsible', 'name')
                ->searchable()
                ->required()
                ->createOptionForm([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('contact')
                        ->label('Contact')
                        ->required()
                        ->maxLength(255)
                        ->unique(),
                ])
                ->createOptionAction(function (Action $action) {
                    return $action
                        ->modalHeading('Create responsible')
                        ->modalSubmitActionLabel('Create responsible')
                        ->modalWidth('lg');
                }),

            ToggleButtons::make('status')
                ->inline()
                ->options(MovementStatus::class)
                ->required(),

            TextInput::make('destination')
                ->required()
                ->maxLength(255),

            RichEditor::make('notes')
                ->columnSpan('full'),
        ];
    }

    public static function getItemsRepeater(): Repeater
    {
        return Repeater::make('items')
            ->relationship()
            ->table([
                TableColumn::make('Item'),
                TableColumn::make('State')
                    ->width(150),
                TableColumn::make('Notes')
                    ->width(300),
            ])
            ->schema([
                Select::make('item_id')
                    ->label('Item')
                    ->options(Item::query()->pluck('name', 'id'))
                    ->required()
                    ->reactive()
                    ->distinct()
                    ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                    ->searchable(),

                ToggleButtons::make('status')
                    ->inline()
                    ->options(ItemStatus::class)
                    ->required(),

                TextInput::make('notes')
                    ->label('Notes'),
            ])
            ->extraItemActions([
                Action::make('openItem')
                    ->tooltip('Open item')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->url(function (array $arguments, Repeater $component): ?string {
                        $itemData = $component->getRawItemState($arguments['item']);

                        $item = Item::find($itemData['item_id']);

                        if (! $item) {
                            return null;
                        }

                        return ItemResource::getUrl('edit', ['record' => $item]);
                    }, shouldOpenInNewTab: true)
                    ->hidden(fn (array $arguments, Repeater $component): bool => blank($component->getRawItemState($arguments['item'])['item_id'])),
            ])
            ->defaultItems(1)
            ->hiddenLabel()
            ->required();
    }
}
