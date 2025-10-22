<?php

namespace App\Filament\Resources\Movements;

use UnitEnum;
use BackedEnum;
use App\Models\Movement;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\Movements\Pages\EditMovement;
use App\Filament\Resources\Movements\Pages\ListMovements;
use App\Filament\Resources\Movements\Pages\CreateMovement;
use App\Filament\Resources\Movements\Pages\ViewMovement;
use App\Filament\Resources\Movements\Tables\MovementsTable;
use App\Filament\Resources\Movements\Widgets\MovementStats;
use App\Filament\Resources\Movements\Schemas\MovementForm;
use App\Filament\Resources\Movements\RelationManagers\PaymentsRelationManager;

class MovementResource extends Resource
{
    protected static ?string $model = Movement::class;

    protected static ?string $slug = 'movements';

    protected static ?string $recordTitleAttribute = 'name';

    protected static string | UnitEnum | null $navigationGroup = 'Asset Management';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-archive-box-arrow-down';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return MovementForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MovementsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
        ];
    }

    public static function getWidgets(): array
    {
        return [
            MovementStats::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMovements::route('/'),
            'create' => CreateMovement::route('/create'),
            'view' => ViewMovement::route('/{record}/view'),
            'edit' => EditMovement::route('/{record}/edit'),
        ];
    }

    /** @return Builder<Movement> */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScope(SoftDeletingScope::class);
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['number', 'name', 'responsible.name'];
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var Movement $record */

        return [
            'Responsible' => optional($record->customer)->name,
        ];
    }

    /** @return Builder<Movement> */
    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->with(['responsible', 'items']);
    }

    /** public static function getNavigationBadge(): ?string
    {
        @var class-string<Model> $modelClass
        $modelClass = static::$model;

        return (string) $modelClass::where('status', 'planned')->count();
    } */
}
