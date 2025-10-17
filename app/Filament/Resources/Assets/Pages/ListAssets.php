<?php

namespace App\Filament\Resources\Assets\Pages;

use App\Filament\Resources\Assets\AssetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use App\Models\Asset\Asset;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class ListAssets extends ListRecords
{
    protected static string $resource = AssetResource::class;

    public ?int $categoryId = null;

    public function mount(): void
    {
        $this->categoryId = request()->query('category');
    }

    protected function getTableQuery(): Builder|Relation|null
    {
        $query = Asset::query();

        if ($this->categoryId) {
            $query->where('asset_category_id', $this->categoryId);
        }

        return $query->with('category');
    }

    // Optional header actions
    // protected function getHeaderActions(): array
    // {
    //     return [
    //         CreateAction::make(),
    //     ];
    // }
}
