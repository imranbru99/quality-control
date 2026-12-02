<?php

namespace App\Filament\DeskWidgets;

use App\Models\QualityCheck;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Quality', (string) QualityCheck::query()->count())
                ->description('Qualitydesk records')
                ->color('primary'),
        ];
    }
}
