<?php

namespace App\Filament\Resources\Assets;

use App\Filament\Resources\Assets\Pages\CreateAsset;
use App\Filament\Resources\Assets\Pages\EditAsset;
use App\Filament\Resources\Assets\Pages\ListAssets;
use App\Filament\Resources\Assets\Schemas\AssetForm;
use App\Filament\Resources\Assets\Tables\AssetsTable;
use App\Models\Asset\Asset;
use App\Models\Asset\AssetCategory; // ✅ penting
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Navigation\NavigationItem;

class AssetResource extends Resource
{
    protected static ?string $model = Asset::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|\UnitEnum|null $navigationGroup = 'Assets';

    protected static ?string $recordTitleAttribute = 'Asset';

    /** ✅ Versi kompatibel dengan Filament 4 Schema API */
    public static function form(Schema $schema): Schema
    {
        return $schema->components(AssetForm::configure());
    }

    public static function table(Table $table): Table
    {
        return AssetsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    /** ✅ Dynamic sidebar menu per kategori */
    public static function getNavigationItems(): array
    {
        $items = [];

        // Ambil semua kategori
        $categories = AssetCategory::orderBy('name')->get();

        foreach ($categories as $category) {
            $items[] = NavigationItem::make()
                ->label($category->name)
                ->group('Assets') // tampil di bawah group "Assets"
                ->icon(Heroicon::OutlinedRectangleStack)
                ->sort(10)
                ->url(static::getUrl('index', ['category' => $category->id]));
        }

        return $items;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssets::route('/'),
            'create' => CreateAsset::route('/create'),
            'edit' => EditAsset::route('/{record}/edit'),
        ];
    }
}
