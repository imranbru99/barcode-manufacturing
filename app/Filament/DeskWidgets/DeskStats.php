<?php

namespace App\Filament\DeskWidgets;

use App\Models\BarcodeManufacturingRecord;
use App\Models\BarcodeManufacturingParty;
use App\Models\BarcodeManufacturingCash;
use App\Models\BarcodeManufacturingCrew;
use App\Models\BarcodeManufacturingSupply;
use App\Models\BarcodeManufacturingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Barcode Manufacturing', (string) BarcodeManufacturingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Barcode Manufacturing', (string) BarcodeManufacturingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live party rows')->color('primary'),            Stat::make('Money · Goldenhouse', (string) BarcodeManufacturingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Osaka', (string) BarcodeManufacturingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Barcode Manufacturing', (string) BarcodeManufacturingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Goldenhouse', (string) BarcodeManufacturingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live diary rows')->color('primary'),
        ];
    }
}
