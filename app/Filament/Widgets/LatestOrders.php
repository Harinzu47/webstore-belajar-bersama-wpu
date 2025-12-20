<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\SalesOrderResource;
use App\Models\SalesOrder;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Number;

class LatestOrders extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';
    
    protected static ?int $sort = 2; // Show after StatsOverview

    public function table(Table $table): Table
    {
        return $table
            ->query(
                SalesOrder::query()->latest()->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('trx_id')
                    ->label('Transaction ID')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('customer_full_name')
                    ->label('Customer'),
                    
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state->label()),
                    
                Tables\Columns\TextColumn::make('total')
                    ->formatStateUsing(fn ($state) => Number::currency($state)),
            ])
            ->actions([
                Tables\Actions\Action::make('View')
                    ->url(fn (SalesOrder $record): string => SalesOrderResource::getUrl('view', ['record' => $record]))
                    ->icon('heroicon-m-eye'),
            ]);
    }
}
