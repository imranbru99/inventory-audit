<?php

namespace App\Filament\DeskWidgets;

use App\Models\InventoryAuditRecord;
use App\Models\InventoryAuditParty;
use App\Models\InventoryAuditCash;
use App\Models\InventoryAuditCrew;
use App\Models\InventoryAuditSupply;
use App\Models\InventoryAuditDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Inventory Audit', (string) InventoryAuditRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Inventory Audit', (string) InventoryAuditParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Pioneerlane', (string) InventoryAuditCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Amsterdam', (string) InventoryAuditCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Inventory Audit', (string) InventoryAuditSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pioneerlane', (string) InventoryAuditDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
