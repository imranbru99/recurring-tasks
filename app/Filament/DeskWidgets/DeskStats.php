<?php

namespace App\Filament\DeskWidgets;

use App\Models\RepeatTask;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Repeat', (string) RepeatTask::query()->count())
                ->description('Repeatask records')
                ->color('primary'),
        ];
    }
}
