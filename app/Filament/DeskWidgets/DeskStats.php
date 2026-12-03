<?php

namespace App\Filament\DeskWidgets;

use App\Models\GarageEventPlannerRecord;
use App\Models\GarageEventPlannerParty;
use App\Models\GarageEventPlannerCash;
use App\Models\GarageEventPlannerCrew;
use App\Models\GarageEventPlannerSupply;
use App\Models\GarageEventPlannerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Garage Event Planner', (string) GarageEventPlannerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Garage Event Planner', (string) GarageEventPlannerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live party rows')->color('primary'),            Stat::make('Money · Civicbarn', (string) GarageEventPlannerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Accra', (string) GarageEventPlannerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Garage Event Planner', (string) GarageEventPlannerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Civicbarn', (string) GarageEventPlannerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live diary rows')->color('primary'),
        ];
    }
}
