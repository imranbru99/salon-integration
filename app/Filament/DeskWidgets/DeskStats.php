<?php

namespace App\Filament\DeskWidgets;

use App\Models\SalonIntegrationRecord;
use App\Models\SalonIntegrationParty;
use App\Models\SalonIntegrationCash;
use App\Models\SalonIntegrationCrew;
use App\Models\SalonIntegrationSupply;
use App\Models\SalonIntegrationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Salon Integration', (string) SalonIntegrationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Salon Integration', (string) SalonIntegrationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live party rows')->color('primary'),            Stat::make('Money · Velvetloft', (string) SalonIntegrationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Istanbul', (string) SalonIntegrationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Salon Integration', (string) SalonIntegrationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Velvetloft', (string) SalonIntegrationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live diary rows')->color('primary'),
        ];
    }
}
