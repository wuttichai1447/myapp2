<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Actions;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationLabel = 'สินค้า';

    protected static ?string $modelLabel = 'สินค้า';

    protected static ?string $pluralModelLabel = 'สินค้า';

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-shopping-bag';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('ชื่อสินค้า')
                    ->required()
                    ->maxLength(255),
                Textarea::make('description')
                    ->label('รายละเอียด')
                    ->rows(3),
                TextInput::make('price')
                    ->label('ราคา')
                    ->numeric()
                    ->required()
                    ->prefix('฿'),
                TextInput::make('stock')
                    ->label('จำนวนคงเหลือ')
                    ->numeric()
                    ->required()
                    ->default(0),
                FileUpload::make('image')
                    ->label('อัปโหลดรูปภาพ')
                    ->image()
                    ->directory('products')
                    ->disk('public')
                    ->visibility('public')
                    ->maxSize(5120) // 5MB
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'])
                    ->imagePreviewHeight('250')
                    ->helperText('รองรับไฟล์: JPG, PNG, GIF, WEBP (สูงสุด 5MB)')
                    ->dehydrated(true)
                    ->required(false),
                TextInput::make('image_url')
                    ->label('หรือใส่ URL รูปภาพ')
                    ->url()
                    ->maxLength(255)
                    ->helperText('ถ้าอัปโหลดไฟล์แล้ว URL นี้จะถูกแทนที่')
                    ->dehydrated(false),
                Toggle::make('is_active')
                    ->label('เปิดใช้งาน')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('รูปภาพ')
                    ->circular()
                    ->size(50),
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('ชื่อสินค้า')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('price')
                    ->label('ราคา')
                    ->money('THB')
                    ->sortable(),
                Tables\Columns\TextColumn::make('stock')
                    ->label('จำนวน')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('สถานะ')
                    ->boolean(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('เจ้าของ')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('สร้างเมื่อ')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('สถานะ')
                    ->placeholder('ทั้งหมด')
                    ->trueLabel('เปิดใช้งาน')
                    ->falseLabel('ปิดใช้งาน'),
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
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
