<?php

namespace App\Filament\Resources\AssetCategories\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms;
use App\Models\Asset\AssetAttribute;

class AssetCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Forms\Components\TextInput::make('name')
                    ->label('Nama Kategori')
                    ->required(),

                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi'),

                Section::make('Field / Atribut')
                    ->description('Tambahkan atau ubah field yang akan digunakan oleh aset di kategori ini.')
                    ->schema([
                        Forms\Components\Repeater::make('attributes')
                            ->label('Daftar Field')
                            ->relationship('attributes')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Nama Field')
                                    ->required(),

                                Forms\Components\TextInput::make('code')
                                    ->label('Kode Field (unik)')
                                    ->helperText('Gunakan huruf kecil dan underscore, misal: serial_number')
                                    ->required()
                                    ->unique(ignoreRecord: true),

                                Forms\Components\Select::make('type')
                                    ->label('Tipe Data')
                                    ->options([
                                        'text' => 'Text',
                                        'number' => 'Number',
                                        'date' => 'Date',
                                        'boolean' => 'Boolean',
                                        'dropdown' => 'Dropdown',
                                        'file' => 'File Upload',
                                    ])
                                    ->required(),

                                Forms\Components\KeyValue::make('options')
                                    ->label('Opsi (untuk dropdown)')
                                    ->addButtonLabel('Tambah opsi')
                                    ->visible(fn ($get) => $get('type') === 'dropdown'),

                                Forms\Components\Toggle::make('is_encrypted')
                                    ->label('Enkripsi Data')
                                    ->default(false),

                                Forms\Components\Toggle::make('is_masked')
                                    ->label('Tampilkan dengan Masking')
                                    ->visible(fn ($get) => $get('is_encrypted')),

                                Forms\Components\Select::make('classification')
                                    ->label('Klasifikasi Data')
                                    ->options([
                                        'biasa' => 'Biasa',
                                        'terbatas' => 'Terbatas',
                                        'rahasia' => 'Rahasia',
                                    ])
                                    ->default('biasa'),
                            ])
                            ->collapsible()
                            ->createItemButtonLabel('Tambah Field Baru')
                            ->orderable('sort_order')
                            ->minItems(1),
                    ]),
            ]);
    }
}
