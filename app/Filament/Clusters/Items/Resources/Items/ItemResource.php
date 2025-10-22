<?php

namespace App\Filament\Clusters\Items\Resources\Items;

use App\Filament\Clusters\Items\ItemsCluster;
use App\Filament\Clusters\Items\Resources\Items\Pages\CreateItem;
use App\Filament\Clusters\Items\Resources\Items\Pages\EditItem;
use App\Filament\Clusters\Items\Resources\Items\Pages\ListItems;
use App\Filament\Clusters\Items\Resources\Items\RelationManagers\CommentsRelationManager;
use App\Filament\Clusters\Items\Resources\Items\Schemas\ItemForm;
use App\Filament\Clusters\Items\Resources\Items\Tables\ItemsTable;
use App\Filament\Clusters\Items\Resources\Items\Widgets\ItemStats;
use App\Models\Item;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ItemResource extends Resource
{
    protected static ?string $model = Item::class;

    protected static ?string $cluster = ItemsCluster::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-bolt';

    protected static ?string $navigationLabel = 'Items';

    protected static ?int $navigationSort = 0;

    public static function form(Schema $schema): Schema
    {
        return ItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ItemsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
        ];
    }

    public static function getWidgets(): array
    {
        return [
            ItemStats::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListItems::route('/'),
            'create' => CreateItem::route('/create'),
            'edit' => EditItem::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'number'];
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var Item $record */

        return [
        ];
    }

    /** @return Builder<Item> */
    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery();
    }
}
