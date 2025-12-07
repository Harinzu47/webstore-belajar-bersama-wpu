<?php

namespace App\Filament\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ActivitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'activities';

    protected static ?string $title = 'Activity History';

    protected static ?string $icon = 'heroicon-o-clock';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('description')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y H:i:s')
                    ->label('When')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('description')
                    ->label('Action')
                    ->badge()
                    ->colors([
                        'success' => 'created',
                        'warning' => 'updated',
                        'danger' => 'deleted',
                    ]),
                    
                Tables\Columns\TextColumn::make('causer.name')
                    ->label('User')
                    ->placeholder('System'),
                    
                Tables\Columns\TextColumn::make('properties.attributes')
                    ->label('New Values')
                    ->limit(50)
                    ->tooltip(fn ($state) => json_encode($state, JSON_PRETTY_PRINT)),
                    
                Tables\Columns\TextColumn::make('properties.old')
                    ->label('Old Values')
                    ->limit(50)
                    ->tooltip(fn ($state) => json_encode($state, JSON_PRETTY_PRINT)),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->form([
                        \Filament\Forms\Components\KeyValue::make('properties.attributes')
                            ->label('New Data'),
                        \Filament\Forms\Components\KeyValue::make('properties.old')
                            ->label('Old Data'),
                    ]),
            ])
            ->bulkActions([
                //
            ]);
    }
}
