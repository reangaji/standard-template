<?php

namespace App\Filament\Resources\Assets\Schemas;

use App\Models\Asset\AssetCategory;
use App\Models\Asset\AssetAttribute;
use App\Models\Asset\AssetValue;
use App\Models\Asset\Asset;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section; // ✅ ini penting
use Filament\Forms;
use Illuminate\Support\Facades\Storage;

class AssetForm
{
    public static function configure(): array
    {
        return [
            Forms\Components\Select::make('asset_category_id')
                ->label('Kategori')
                ->options(AssetCategory::pluck('name', 'id'))
                ->reactive()
                ->required()
                ->afterStateUpdated(fn ($state, callable $set) => $set('attributes', []))
                ->disabled(fn ($record) => filled($record)), // ✅ disable kalau edit

            Forms\Components\TextInput::make('name')
                ->label('Nama Aset')
                ->required(),

            Section::make('Atribut Dinamis')
                ->schema(fn (callable $get) => self::getDynamicFields($get('asset_category_id')))
                ->columns(2)
                ->key('attributes'),
        ];
    }

    /**
     * Generate field dinamis berdasarkan kategori
     */
    protected static function getDynamicFields($categoryId): array
    {
        if (!$categoryId) return [];

        $assetParam = request()->route('record');
        $assetId = null;

        if (is_object($assetParam) && property_exists($assetParam, 'id')) {
            $assetId = $assetParam->id;
        } elseif (is_string($assetParam) || is_numeric($assetParam)) {
            $assetId = $assetParam;
        }

        $existingValues = [];

        if ($assetId) {
            $existingValues = \App\Models\Asset\AssetValue::where('asset_id', $assetId)
                ->pluck('value', 'asset_attribute_id')
                ->toArray();
        }

        $attributes = \App\Models\Asset\AssetAttribute::where('asset_category_id', $categoryId)->get();
        $fields = [];
        

        foreach ($attributes as $attr) {

            

            $fieldName = "attributes.{$attr->code}";
            $label = $attr->name;
            $default = $existingValues[$attr->id] ?? null;

            if ($attr->is_encrypted && $default) {
                $default = \App\Services\EncryptionService::decrypt($default);
            }

            \Log::info('Default values', ['attr' => $attr->name, 'value' => $default]);
            
            // decode opsi dropdown
            $options = [];
            if ($attr->options) {
                $decoded = is_string($attr->options) ? json_decode($attr->options, true) : $attr->options;
                $options = is_array($decoded) ? array_combine($decoded, $decoded) : [];
            }

            switch ($attr->type) {
                case 'text':
                    $fields[] = \Filament\Forms\Components\TextInput::make($fieldName)
                        ->label($label)
                        
                        ->afterStateHydrated(function ($component, $state) use ($default) {
                            if (blank($state) && filled($default)) {
                                $component->state($default);
                            }
                        });
                    break;
                case 'number':
                    $fields[] = \Filament\Forms\Components\TextInput::make($fieldName)
                        ->numeric()
                        ->label($label)
                        ->afterStateHydrated(function ($component, $state) use ($default) {
                            if (blank($state) && filled($default)) {
                                $component->state($default);
                            }
                        });
                    break;
                case 'date':
                    $fields[] = \Filament\Forms\Components\DatePicker::make($fieldName)
                        ->label($label)
                        ->afterStateHydrated(function ($component, $state) use ($default) {
                            if (blank($state) && filled($default)) {
                                $component->state($default);
                            }
                        });
                    break;
                case 'boolean':
                    $fields[] = \Filament\Forms\Components\Toggle::make($fieldName)
                        ->label($label)
                        ->afterStateHydrated(function ($component, $state) use ($default) {
                            if (is_null($state) && filled($default)) {
                                $component->state((bool) $default);
                            }
                        });
                    break;
                case 'dropdown':
                    $fields[] = \Filament\Forms\Components\Select::make($fieldName)
                        ->label($label)
                        ->options($options)
                        ->afterStateHydrated(function ($component, $state) use ($default) {
                            if (blank($state) && filled($default)) {
                                $component->state($default);
                            }
                        });
                    break;
                case 'file':
                    $fields[] = \Filament\Forms\Components\FileUpload::make($fieldName)
                        ->label($label)
                        ->directory('assets/temp')
                        ->preserveFilenames()
                        ->maxSize(5120)
                        ->afterStateHydrated(function ($component, $state) use ($default) {
                            if (blank($state) && filled($default)) {
                                $component->state($default);
                            }
                        });
                    break;
            }
        }

        return $fields;
    }

    /**
     * Simpan nilai EAV setelah form disubmit.
     */
    public static function saveEavAttributes(Asset $asset, array $data): void
    {
        $attributes = AssetAttribute::where('asset_category_id', $asset->asset_category_id)->get();

        foreach ($attributes as $attr) {
            $code = $attr->code;
            $value = $data['attributes'][$code] ?? null;

            if ($attr->type === 'file' && is_string($value) && str_starts_with($value, 'assets/temp/')) {
                $filename = basename($value);
                $newPath = "assets/{$asset->id}/{$filename}";
                Storage::move($value, $newPath);
                $value = $newPath;
            }

            $row = AssetValue::firstOrNew([
                'asset_id' => $asset->id,
                'asset_attribute_id' => $attr->id,
            ]);

            // supaya mutator setValueAttribute bisa tahu atributnya
            $row->setRelation('attribute', $attr);
            $row->value = $value;
            $row->save();
        }
    }
}
