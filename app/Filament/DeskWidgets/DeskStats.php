<?php

namespace App\Filament\DeskWidgets;

use App\Models\EducationFormBuilderRecord;
use App\Models\EducationFormBuilderParty;
use App\Models\EducationFormBuilderCash;
use App\Models\EducationFormBuilderCrew;
use App\Models\EducationFormBuilderSupply;
use App\Models\EducationFormBuilderDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Education Form Builder', (string) EducationFormBuilderRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Education Form Builder', (string) EducationFormBuilderParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live party rows')->color('primary'),            Stat::make('Money · Kindredroom', (string) EducationFormBuilderCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mexico City', (string) EducationFormBuilderCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Education Form Builder', (string) EducationFormBuilderSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Kindredroom', (string) EducationFormBuilderDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live diary rows')->color('primary'),
        ];
    }
}
