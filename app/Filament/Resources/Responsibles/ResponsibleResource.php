<?php

namespace App\Filament\Resources\Responsibles;

use App\Filament\Resources\Responsibles\Pages\CreateResponsible;
use App\Filament\Resources\Responsibles\Pages\EditResponsible;
use App\Filament\Resources\Responsibles\Pages\ListResponsibles;
use App\Filament\Resources\Responsibles\RelationManagers\AddressesRelationManager;
use App\Filament\Resources\Responsibles\RelationManagers\PaymentsRelationManager;
use App\Filament\Resources\Responsibles\Schemas\ResponsibleForm;
use App\Filament\Resources\Responsibles\Tables\ResponsiblesTable;
use App\Models\Responsible;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class ResponsibleResource extends Resource
{
    protected static ?string $model = Responsible::class;

    protected static ?string $slug = 'responsibles';

    protected static ?string $recordTitleAttribute = 'name';

    protected static string | UnitEnum | null $navigationGroup = 'Asset Management';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-user-group';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return ResponsibleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ResponsiblesTable::configure($table);
    }

    /** @return Builder<Responsible> */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScope(SoftDeletingScope::class);
    }

    public static function getRelations(): array
    {
        return [
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListResponsibles::route('/'),
            'create' => CreateResponsible::route('/create'),
            'edit' => EditResponsible::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'contact'];
    }
}
