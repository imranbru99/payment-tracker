<?php

namespace App\Filament\DeskWidgets;

use App\Models\PaymentRow;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Payments', (string) PaymentRow::query()->count())
                ->description('Paidlog records')
                ->color('primary'),
        ];
    }
}
