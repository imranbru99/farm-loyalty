<?php

namespace App\Filament\DeskWidgets;

use App\Models\FarmLoyaltyRecord;
use App\Models\FarmLoyaltyParty;
use App\Models\FarmLoyaltyCash;
use App\Models\FarmLoyaltyCrew;
use App\Models\FarmLoyaltySupply;
use App\Models\FarmLoyaltyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Farm Loyalty', (string) FarmLoyaltyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Farm Loyalty', (string) FarmLoyaltyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live party rows')->color('primary'),            Stat::make('Money · Quarrypost', (string) FarmLoyaltyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Shanghai', (string) FarmLoyaltyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Farm Loyalty', (string) FarmLoyaltySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quarrypost', (string) FarmLoyaltyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live diary rows')->color('primary'),
        ];
    }
}
