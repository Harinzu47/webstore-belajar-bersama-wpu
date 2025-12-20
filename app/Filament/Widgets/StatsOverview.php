<?php

namespace App\Filament\Widgets;

use App\Models\SalesOrder;
use App\Models\User;
use App\States\SalesOrder\Completed;
use App\States\SalesOrder\Pending;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Revenue', Number::currency(SalesOrder::whereState('status', Completed::class)->sum('total')))
                ->description('Total completed orders')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
                
            Stat::make('New Orders', SalesOrder::whereState('status', Pending::class)->count())
                ->description('Orders waiting for processing')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('warning'),
                
            Stat::make('Total Customers', User::count())
                ->description('Registered users')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),
        ];
    }
}
