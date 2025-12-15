<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Tables;
use Filament\Actions;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationLabel = 'Produk';
    protected static ?string $modelLabel = 'Produk';
    protected static ?string $pluralModelLabel = 'Produk';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Group::make()
                ->schema([
                    Section::make('Informasi Produk')
                        ->columnSpanFull()
                        ->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Nama Produk')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (string $state, Set $set) => $set('slug', Str::slug($state))),

                            Forms\Components\TextInput::make('slug')
                                ->label('Slug')
                                ->required()
                                ->maxLength(255)
                                ->unique(ignoreRecord: true),

                            Forms\Components\Select::make('category_id')
                                ->label('Kategori')
                                ->relationship('category', 'name')
                                ->required()
                                ->searchable()
                                ->preload(),

                            Forms\Components\Select::make('condition')
                                ->label('Kondisi')
                                ->options([
                                    'Baru' => 'Baru',
                                    'Bekas - Like New' => 'Bekas - Like New',
                                    'Bekas - Baik' => 'Bekas - Baik',
                                    'Bekas - Cukup' => 'Bekas - Cukup',
                                ])
                                ->required(),

                            Forms\Components\RichEditor::make('description')
                                ->label('Deskripsi')
                                ->required()
                                ->columnSpanFull(),
                        ])
                        ->columns(2),

                    Section::make('Spesifikasi')
                        ->columnSpanFull()
                        ->schema([
                            Forms\Components\KeyValue::make('specifications')
                                ->label('Spesifikasi Produk')
                                ->keyLabel('Spesifikasi')
                                ->valueLabel('Detail')
                                ->addActionLabel('Tambah Spesifikasi')
                                ->reorderable(),
                        ]),

                    Section::make('Gambar')
                        ->columnSpanFull()
                        ->schema([
                            Forms\Components\FileUpload::make('images')
                                ->label('Gambar Produk')
                                ->image()
                                ->multiple()
                                ->directory('products')
                                ->reorderable()
                                ->visibility('public')
                                ->maxFiles(5),
                        ]),
                ])
                ->columnSpan(['lg' => 2]),

            Group::make()
                ->schema([
                    Section::make('Harga')
                        ->columnSpanFull()
                        ->schema([
                            Forms\Components\TextInput::make('price')
                                ->label('Harga Lelang')
                                ->required()
                                ->numeric()
                                ->prefix('Rp')
                                ->minValue(0),

                            Forms\Components\TextInput::make('original_price')
                                ->label('Harga Normal')
                                ->numeric()
                                ->prefix('Rp')
                                ->minValue(0)
                                ->helperText('Opsional, untuk menampilkan diskon'),
                        ]),

                    Section::make('Detail Tambahan')
                        ->columnSpanFull()
                        ->schema([
                            Forms\Components\TextInput::make('location')
                                ->label('Lokasi')
                                ->required()
                                ->maxLength(255),

                            Forms\Components\TextInput::make('warranty')
                                ->label('Garansi')
                                ->maxLength(255)
                                ->helperText('Contoh: Garansi Toko 3 Bulan'),
                        ]),

                    Section::make('Status')
                        ->columnSpanFull()
                        ->schema([
                            Forms\Components\Toggle::make('is_active')
                                ->label('Aktif')
                                ->default(true),

                            Forms\Components\Toggle::make('is_featured')
                                ->label('Produk Unggulan')
                                ->default(false),

                            Forms\Components\Toggle::make('is_sold')
                                ->label('Sudah Terjual')
                                ->default(false),
                        ]),
                ])
                ->columnSpan(['lg' => 1]),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->deferFilters(false)
            ->columns([
                Tables\Columns\ImageColumn::make('images')
                    ->label('Gambar')
                    ->circular()
                    ->stacked()
                    ->limit(1),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->sortable()
                    ->badge(),

                Tables\Columns\TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('condition')
                    ->label('Kondisi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Baru' => 'success',
                        'Bekas - Like New' => 'info',
                        'Bekas - Baik' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('location')
                    ->label('Lokasi')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Unggulan')
                    ->boolean(),

                Tables\Columns\IconColumn::make('is_sold')
                    ->label('Terjual')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-badge')
                    ->falseIcon('heroicon-o-clock')
                    ->trueColor('success')
                    ->falseColor('gray'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->label('Kategori'),

                Tables\Filters\SelectFilter::make('condition')
                    ->label('Kondisi')
                    ->options([
                        'Baru' => 'Baru',
                        'Bekas - Like New' => 'Bekas - Like New',
                        'Bekas - Baik' => 'Bekas - Baik',
                        'Bekas - Cukup' => 'Bekas - Cukup',
                    ]),

                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Unggulan'),

                Tables\Filters\TernaryFilter::make('is_sold')
                    ->label('Status Terjual'),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
            ])
            ->recordActions([
                Actions\ViewAction::make(),
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
