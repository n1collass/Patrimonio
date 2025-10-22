<?php

namespace App\Filament\Clusters\Items\Resources\Categories;

use App\Filament\Clusters\Items\ItemsCluster;
use App\Filament\Clusters\Items\Resources\Categories\Pages\CreateCategory;
use App\Filament\Clusters\Items\Resources\Categories\Pages\EditCategory;
use App\Filament\Clusters\Items\Resources\Categories\Pages\ListCategories;
use App\Filament\Clusters\Items\Resources\Categories\RelationManagers\ItemsRelationManager;
use App\Filament\Clusters\Items\Resources\Categories\Schemas\CategoryForm;
use App\Filament\Clusters\Items\Resources\Categories\Tables\CategoriesTable;
use App\Models\Category;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $cluster = ItemsCluster::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationParentItem = 'Items';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return CategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategoriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCategories::route('/'),
            'create' => CreateCategory::route('/create'),
            'edit' => EditCategory::route('/{record}/edit'),
        ];
    }
}
