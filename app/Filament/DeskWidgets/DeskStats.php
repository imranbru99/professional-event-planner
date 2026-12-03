<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalEventPlannerRecord;
use App\Models\ProfessionalEventPlannerParty;
use App\Models\ProfessionalEventPlannerCash;
use App\Models\ProfessionalEventPlannerCrew;
use App\Models\ProfessionalEventPlannerSupply;
use App\Models\ProfessionalEventPlannerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional Event Planner', (string) ProfessionalEventPlannerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional Event Planner', (string) ProfessionalEventPlannerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live party rows')->color('primary'),            Stat::make('Money · Nimbusgate', (string) ProfessionalEventPlannerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Bangkok', (string) ProfessionalEventPlannerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional Event Planner', (string) ProfessionalEventPlannerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Nimbusgate', (string) ProfessionalEventPlannerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live diary rows')->color('primary'),
        ];
    }
}
