<?php

namespace App\Filament\DeskWidgets;

use App\Models\TaxTrackerFoodRecord;
use App\Models\TaxTrackerFoodParty;
use App\Models\TaxTrackerFoodCash;
use App\Models\TaxTrackerFoodCrew;
use App\Models\TaxTrackerFoodSupply;
use App\Models\TaxTrackerFoodDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Tax Tracker Food', (string) TaxTrackerFoodRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Tax Tracker Food', (string) TaxTrackerFoodParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live party rows')->color('primary'),            Stat::make('Money · Cleardesk', (string) TaxTrackerFoodCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Accra', (string) TaxTrackerFoodCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Tax Tracker Food', (string) TaxTrackerFoodSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Cleardesk', (string) TaxTrackerFoodDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live diary rows')->color('primary'),
        ];
    }
}
