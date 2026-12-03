<?php

namespace App\Filament\DeskWidgets;

use App\Models\SalonBudgetRecord;
use App\Models\SalonBudgetParty;
use App\Models\SalonBudgetCash;
use App\Models\SalonBudgetCrew;
use App\Models\SalonBudgetSupply;
use App\Models\SalonBudgetDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Salon Budget', (string) SalonBudgetRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Salon Budget', (string) SalonBudgetParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live party rows')->color('primary'),            Stat::make('Money · Orchardfield', (string) SalonBudgetCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dhaka', (string) SalonBudgetCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Salon Budget', (string) SalonBudgetSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Orchardfield', (string) SalonBudgetDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live diary rows')->color('primary'),
        ];
    }
}
