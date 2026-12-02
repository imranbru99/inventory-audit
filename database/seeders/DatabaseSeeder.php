<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\InventoryAuditRecord;
use App\Models\InventoryAuditParty;
use App\Models\InventoryAuditCash;
use App\Models\InventoryAuditCrew;
use App\Models\InventoryAuditSupply;
use App\Models\InventoryAuditDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Pioneerlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3100000020',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@inventory-audit.test'],
            [
                'name' => 'Elena Horvat Pioneerlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+31000000201',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@inventory-audit.test'],
            [
                'name' => 'Jonas Silva Pioneerlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+31000000202',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pioneerlane',
            'legal_name' => 'Pioneerlane Inventory Audit',
            'tagline' => 'Inventory Audit in Amsterdam',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Netherlands',
            'city' => 'Amsterdam',
            'currency' => 'EUR',
            'address' => '120 Damrak, Amsterdam, Netherlands',
            'timezone' => 'Europe/Amsterdam',
            'locale' => 'nl_NL',
            'company_phone' => '+3100000020',
            'company_email' => 'hello@inventory-audit.test',
            'whatsapp' => '3100000020',
            'service_area' => 'Amsterdam, Netherlands',
            'tax_name' => 'BTW',
            'tax_rate' => '21',
            'invoice_prefix' => 'PION-0020',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                InventoryAuditRecord::query()->updateOrCreate(
            ['sku_code' => 'Inventory Audit record 1 · Elena Horvat · Pioneerlane'],
            [
                'sku_code' => 'Inventory Audit record 1 · Elena Horvat · Pioneerlane',
                'bin_code' => 'Amsterdam Bin 1',
                'on_hand' => 22,
                'reorder_at' => 22,
                'priority_band' => 'low',
                'balance_due' => 420.00
            ]
        );
        InventoryAuditRecord::query()->updateOrCreate(
            ['sku_code' => 'Inventory Audit record 2 · Jonas Silva · Pioneerlane'],
            [
                'sku_code' => 'Inventory Audit record 2 · Jonas Silva · Pioneerlane',
                'bin_code' => 'Amsterdam Bin 2',
                'on_hand' => 27,
                'reorder_at' => 27,
                'priority_band' => 'normal',
                'balance_due' => 444.00
            ]
        );
        InventoryAuditRecord::query()->updateOrCreate(
            ['sku_code' => 'Inventory Audit record 3 · Ines Horvat · Pioneerlane'],
            [
                'sku_code' => 'Inventory Audit record 3 · Ines Horvat · Pioneerlane',
                'bin_code' => 'Amsterdam Bin 3',
                'on_hand' => 32,
                'reorder_at' => 32,
                'priority_band' => 'high',
                'balance_due' => 468.00
            ]
        );
        InventoryAuditRecord::query()->updateOrCreate(
            ['sku_code' => 'Inventory Audit record 4 · Hugo Silva · Pioneerlane'],
            [
                'sku_code' => 'Inventory Audit record 4 · Hugo Silva · Pioneerlane',
                'bin_code' => 'Amsterdam Bin 4',
                'on_hand' => 37,
                'reorder_at' => 37,
                'priority_band' => 'urgent',
                'balance_due' => 492.00
            ]
        );
        InventoryAuditParty::query()->updateOrCreate(
            ['shopper_name' => 'Inventory Audit party 1 · Greta Horvat · Pioneerlane'],
            [
                'shopper_name' => 'Inventory Audit party 1 · Greta Horvat · Pioneerlane',
                'loyalty_code' => 'Amsterdam Loyalty code 1',
                'visit_count' => 22,
                'lifetime_spend' => 431.00,
                'window_start' => '2026-12-21 08:15:00',
                'approved_flag' => true
            ]
        );
        InventoryAuditParty::query()->updateOrCreate(
            ['shopper_name' => 'Inventory Audit party 2 · Luca Silva · Pioneerlane'],
            [
                'shopper_name' => 'Inventory Audit party 2 · Luca Silva · Pioneerlane',
                'loyalty_code' => 'Amsterdam Loyalty code 2',
                'visit_count' => 27,
                'lifetime_spend' => 455.00,
                'window_start' => '2026-12-22 09:15:00',
                'approved_flag' => false
            ]
        );
        InventoryAuditParty::query()->updateOrCreate(
            ['shopper_name' => 'Inventory Audit party 3 · Freya Horvat · Pioneerlane'],
            [
                'shopper_name' => 'Inventory Audit party 3 · Freya Horvat · Pioneerlane',
                'loyalty_code' => 'Amsterdam Loyalty code 3',
                'visit_count' => 32,
                'lifetime_spend' => 479.00,
                'window_start' => '2026-12-23 10:15:00',
                'approved_flag' => true
            ]
        );
        InventoryAuditParty::query()->updateOrCreate(
            ['shopper_name' => 'Inventory Audit party 4 · Mateo Silva Pioneerlane · Pioneerlane'],
            [
                'shopper_name' => 'Inventory Audit party 4 · Mateo Silva Pioneerlane · Pioneerlane',
                'loyalty_code' => 'Amsterdam Loyalty code 4',
                'visit_count' => 37,
                'lifetime_spend' => 503.00,
                'window_start' => '2026-12-24 11:15:00',
                'approved_flag' => false
            ]
        );
        InventoryAuditCash::query()->updateOrCreate(
            ['money_title' => 'Inventory Audit cash 1 · Clara Horvat · Pioneerlane'],
            [
                'money_title' => 'Inventory Audit cash 1 · Clara Horvat · Pioneerlane',
                'payer_name' => 'Clara Horvat',
                'net_amount' => 442.00,
                'paid_amount' => 442.00,
                'late_fee' => 442.00,
                'money_note' => 'Inventory Audit cash 1 · Clara Horvat · Pioneerlane is a retail row for Pioneerlane in Amsterdam, Netherlands. The amount on this row is 442.00 EUR. It belongs on the Money · Pioneerlane book and is not reused by another application.'
            ]
        );
        InventoryAuditCash::query()->updateOrCreate(
            ['money_title' => 'Inventory Audit cash 2 · Soren Silva · Pioneerlane'],
            [
                'money_title' => 'Inventory Audit cash 2 · Soren Silva · Pioneerlane',
                'payer_name' => 'Soren Silva',
                'net_amount' => 466.00,
                'paid_amount' => 466.00,
                'late_fee' => 466.00,
                'money_note' => 'Inventory Audit cash 2 · Soren Silva · Pioneerlane is a retail row for Pioneerlane in Amsterdam, Netherlands. The amount on this row is 466.00 EUR. It belongs on the Money · Pioneerlane book and is not reused by another application.'
            ]
        );
        InventoryAuditCash::query()->updateOrCreate(
            ['money_title' => 'Inventory Audit cash 3 · Petra Horvat · Pioneerlane'],
            [
                'money_title' => 'Inventory Audit cash 3 · Petra Horvat · Pioneerlane',
                'payer_name' => 'Petra Horvat',
                'net_amount' => 490.00,
                'paid_amount' => 490.00,
                'late_fee' => 490.00,
                'money_note' => 'Inventory Audit cash 3 · Petra Horvat · Pioneerlane is a retail row for Pioneerlane in Amsterdam, Netherlands. The amount on this row is 490.00 EUR. It belongs on the Money · Pioneerlane book and is not reused by another application.'
            ]
        );
        InventoryAuditCash::query()->updateOrCreate(
            ['money_title' => 'Inventory Audit cash 4 · Nolan Silva · Pioneerlane'],
            [
                'money_title' => 'Inventory Audit cash 4 · Nolan Silva · Pioneerlane',
                'payer_name' => 'Nolan Silva',
                'net_amount' => 514.00,
                'paid_amount' => 514.00,
                'late_fee' => 514.00,
                'money_note' => 'Inventory Audit cash 4 · Nolan Silva · Pioneerlane is a retail row for Pioneerlane in Amsterdam, Netherlands. The amount on this row is 514.00 EUR. It belongs on the Money · Pioneerlane book and is not reused by another application.'
            ]
        );
        InventoryAuditCrew::query()->updateOrCreate(
            ['crew_name' => 'Inventory Audit crew 1 · Elena Horvat Pioneerlane · Pioneerlane'],
            [
                'crew_name' => 'Inventory Audit crew 1 · Elena Horvat Pioneerlane · Pioneerlane',
                'role_title' => 'Amsterdam Role title 1',
                'hired_on' => '2026-12-21',
                'active_crew' => true,
                'skill_name' => 'Elena Horvat Pioneerlane',
                'badge_code' => 'Amsterdam Badge 1'
            ]
        );
        InventoryAuditCrew::query()->updateOrCreate(
            ['crew_name' => 'Inventory Audit crew 2 · Jonas Silva Pioneerlane · Pioneerlane'],
            [
                'crew_name' => 'Inventory Audit crew 2 · Jonas Silva Pioneerlane · Pioneerlane',
                'role_title' => 'Amsterdam Role title 2',
                'hired_on' => '2026-12-22',
                'active_crew' => false,
                'skill_name' => 'Jonas Silva Pioneerlane',
                'badge_code' => 'Amsterdam Badge 2'
            ]
        );
        InventoryAuditCrew::query()->updateOrCreate(
            ['crew_name' => 'Inventory Audit crew 3 · Ines Horvat Pioneerlane · Pioneerlane'],
            [
                'crew_name' => 'Inventory Audit crew 3 · Ines Horvat Pioneerlane · Pioneerlane',
                'role_title' => 'Amsterdam Role title 3',
                'hired_on' => '2026-12-23',
                'active_crew' => true,
                'skill_name' => 'Ines Horvat Pioneerlane',
                'badge_code' => 'Amsterdam Badge 3'
            ]
        );
        InventoryAuditCrew::query()->updateOrCreate(
            ['crew_name' => 'Inventory Audit crew 4 · Hugo Silva Pioneerlane · Pioneerlane'],
            [
                'crew_name' => 'Inventory Audit crew 4 · Hugo Silva Pioneerlane · Pioneerlane',
                'role_title' => 'Amsterdam Role title 4',
                'hired_on' => '2026-12-24',
                'active_crew' => false,
                'skill_name' => 'Hugo Silva Pioneerlane',
                'badge_code' => 'Amsterdam Badge 4'
            ]
        );
        InventoryAuditSupply::query()->updateOrCreate(
            ['supplier_name' => 'Inventory Audit supply 1 · Greta Horvat Pioneerlane · Pioneerlane'],
            [
                'supplier_name' => 'Inventory Audit supply 1 · Greta Horvat Pioneerlane · Pioneerlane',
                'item_name' => 'Greta Horvat Pioneerlane',
                'next_delivery' => '2026-12-21',
                'min_order' => 22,
                'quality_ok' => true,
                'tax_number' => 'Amsterdam Tax number 1'
            ]
        );
        InventoryAuditSupply::query()->updateOrCreate(
            ['supplier_name' => 'Inventory Audit supply 2 · Luca Silva Pioneerlane · Pioneerlane'],
            [
                'supplier_name' => 'Inventory Audit supply 2 · Luca Silva Pioneerlane · Pioneerlane',
                'item_name' => 'Luca Silva Pioneerlane',
                'next_delivery' => '2026-12-22',
                'min_order' => 27,
                'quality_ok' => false,
                'tax_number' => 'Amsterdam Tax number 2'
            ]
        );
        InventoryAuditSupply::query()->updateOrCreate(
            ['supplier_name' => 'Inventory Audit supply 3 · Freya Horvat Pioneerlane · Pioneerlane'],
            [
                'supplier_name' => 'Inventory Audit supply 3 · Freya Horvat Pioneerlane · Pioneerlane',
                'item_name' => 'Freya Horvat Pioneerlane',
                'next_delivery' => '2026-12-23',
                'min_order' => 32,
                'quality_ok' => true,
                'tax_number' => 'Amsterdam Tax number 3'
            ]
        );
        InventoryAuditSupply::query()->updateOrCreate(
            ['supplier_name' => 'Inventory Audit supply 4 · Mateo Silva Pioneerlane · Pioneerlane'],
            [
                'supplier_name' => 'Inventory Audit supply 4 · Mateo Silva Pioneerlane · Pioneerlane',
                'item_name' => 'Mateo Silva Pioneerlane',
                'next_delivery' => '2026-12-24',
                'min_order' => 37,
                'quality_ok' => false,
                'tax_number' => 'Amsterdam Tax number 4'
            ]
        );
        InventoryAuditDiary::query()->updateOrCreate(
            ['entry_title' => 'Inventory Audit diary 1 · Clara Horvat Pioneerlane · Pioneerlane'],
            [
                'entry_title' => 'Inventory Audit diary 1 · Clara Horvat Pioneerlane · Pioneerlane',
                'happened_on' => '2026-12-21',
                'witness_name' => 'Clara Horvat Pioneerlane',
                'minutes_spent' => 22,
                'cost_impact' => 475.00,
                'diary_note' => 'Inventory Audit diary 1 · Clara Horvat Pioneerlane · Pioneerlane is a retail row for Pioneerlane in Amsterdam, Netherlands. The amount on this row is 475.00 EUR. It belongs on the Diary · Pioneerlane book and is not reused by another application.'
            ]
        );
        InventoryAuditDiary::query()->updateOrCreate(
            ['entry_title' => 'Inventory Audit diary 2 · Soren Silva Pioneerlane · Pioneerlane'],
            [
                'entry_title' => 'Inventory Audit diary 2 · Soren Silva Pioneerlane · Pioneerlane',
                'happened_on' => '2026-12-22',
                'witness_name' => 'Soren Silva Pioneerlane',
                'minutes_spent' => 27,
                'cost_impact' => 499.00,
                'diary_note' => 'Inventory Audit diary 2 · Soren Silva Pioneerlane · Pioneerlane is a retail row for Pioneerlane in Amsterdam, Netherlands. The amount on this row is 499.00 EUR. It belongs on the Diary · Pioneerlane book and is not reused by another application.'
            ]
        );
        InventoryAuditDiary::query()->updateOrCreate(
            ['entry_title' => 'Inventory Audit diary 3 · Petra Horvat Pioneerlane · Pioneerlane'],
            [
                'entry_title' => 'Inventory Audit diary 3 · Petra Horvat Pioneerlane · Pioneerlane',
                'happened_on' => '2026-12-23',
                'witness_name' => 'Petra Horvat Pioneerlane',
                'minutes_spent' => 32,
                'cost_impact' => 523.00,
                'diary_note' => 'Inventory Audit diary 3 · Petra Horvat Pioneerlane · Pioneerlane is a retail row for Pioneerlane in Amsterdam, Netherlands. The amount on this row is 523.00 EUR. It belongs on the Diary · Pioneerlane book and is not reused by another application.'
            ]
        );
        InventoryAuditDiary::query()->updateOrCreate(
            ['entry_title' => 'Inventory Audit diary 4 · Nolan Silva Pioneerlane · Pioneerlane'],
            [
                'entry_title' => 'Inventory Audit diary 4 · Nolan Silva Pioneerlane · Pioneerlane',
                'happened_on' => '2026-12-24',
                'witness_name' => 'Nolan Silva Pioneerlane',
                'minutes_spent' => 37,
                'cost_impact' => 547.00,
                'diary_note' => 'Inventory Audit diary 4 · Nolan Silva Pioneerlane · Pioneerlane is a retail row for Pioneerlane in Amsterdam, Netherlands. The amount on this row is 547.00 EUR. It belongs on the Diary · Pioneerlane book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'inventory-audit-open'],
            [
                'title' => 'How Pioneerlane opens Inventory Audit',
                'excerpt' => 'Inventory Audit at Pioneerlane is how a Amsterdam shop opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Pioneerlane in Amsterdam runs Inventory Audit from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'inventory-audit-monday'],
            [
                'title' => 'Inventory Audit Monday checklist',
                'category' => 'retail',
                'body' => 'Open Inventory Audit, then Money · Pioneerlane, then Diary · Pioneerlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
