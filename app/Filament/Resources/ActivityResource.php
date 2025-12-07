<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityResource\Pages;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Spatie\Activitylog\Models\Activity;

class ActivityResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static ?string $navigationIcon = 'heroicon-o-list-bullet';

    protected static ?string $navigationGroup = 'System';
    
    protected static ?string $label = 'Log Activity';

    protected static ?string $pluralLabel = 'Activity Logs';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Read-only view mainly handled by table, but if viewed:
                \Filament\Forms\Components\Section::make('Changes')
                    ->schema([
                        \Filament\Forms\Components\KeyValue::make('properties.old')
                            ->label('Old Values')
                            ->keyLabel('Field')
                            ->valueLabel('Value'),
                        \Filament\Forms\Components\KeyValue::make('properties.attributes')
                            ->label('New Values')
                            ->keyLabel('Field')
                            ->valueLabel('Value'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y H:i:s')
                    ->sortable()
                    ->label('Date'),
                    
                Tables\Columns\TextColumn::make('causer.name')
                    ->label('User')
                    ->searchable()
                    ->placeholder('System'),

                Tables\Columns\TextColumn::make('description')
                    ->searchable()
                    ->label('Description'),

                Tables\Columns\TextColumn::make('subject_type')
                    ->label('Subject')
                    ->formatStateUsing(fn ($state) => class_basename($state))
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('subject.id')
                    ->label('Subject ID')
                    ->searchable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                //
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListActivities::route('/'),
            'view' => Pages\ViewActivity::route('/{record}'),
        ];
    }
    
    public static function canCreate(): bool
    {
        return false;
    }
    
    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }
}
