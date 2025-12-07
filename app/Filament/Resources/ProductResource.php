<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Dom\Text;
use Filament\Forms;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\SpatieTagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use function PHPSTORM_META\type;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Section::make()->schema([
                    SpatieMediaLibraryFileUpload::make('cover')
                        ->collection('cover'),
                    SpatieMediaLibraryFileUpload::make('gallery')
                        ->collection('gallery')
                        ->multiple(),
                    TextInput::make('name')
                        ->label('Product Name'),
                    TextInput::make('sku')
                        ->label('SKU')
                        ->unique(ignoreRecord: true),
                    TextInput::make('slug')
                        ->label('Slug')
                        ->unique(ignoreRecord: true),
                    SpatieTagsInput::make('tags')
                        ->type('collection')
                        ->label('Tags'),
                    TextInput::make('stock')
                        ->label('Stock')
                        ->numeric()
                        ->default(0),
                    TextInput::make('price')
                        ->label('Price')
                        ->numeric()
                        ->prefix('Rp'),
                    TextInput::make('weight')
                        ->label('Weight')
                        ->numeric()
                        ->suffix('gram'),
                    MarkdownEditor::make('description')
                        ->label('Description'),
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Product Name'),
                TextColumn::make('sku')
                    ->label('SKU'),
                TextColumn::make('slug')
                    ->label('Slug'),
                TextColumn::make('stock')
                    ->label('Stock'),
                TextColumn::make('price')
                    ->label('Price'),
                TextColumn::make('weight')
                    ->label('Weight'),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\RelationManagers\ActivitiesRelationManager::class,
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
