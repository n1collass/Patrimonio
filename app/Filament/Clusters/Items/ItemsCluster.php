<?php

namespace App\Filament\Clusters\Items;

use BackedEnum;
use Filament\Clusters\Cluster;
use UnitEnum;

class ItemsCluster extends Cluster
{
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static string | UnitEnum | null $navigationGroup = 'Asset Management';

    protected static ?int $navigationSort = 0;

    protected static ?string $slug = 'items';
}
