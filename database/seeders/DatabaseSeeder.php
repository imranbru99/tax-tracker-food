<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TaxTrackerFoodRecord;
use App\Models\TaxTrackerFoodParty;
use App\Models\TaxTrackerFoodCash;
use App\Models\TaxTrackerFoodCrew;
use App\Models\TaxTrackerFoodSupply;
use App\Models\TaxTrackerFoodDiary;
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
                'name' => 'Cleardesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23300000124',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@tax-tracker-food.test'],
            [
                'name' => 'Amara Abebe Cleardesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+233000001241',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@tax-tracker-food.test'],
            [
                'name' => 'Chika Adebayo Cleardesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+233000001242',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cleardesk',
            'legal_name' => 'Cleardesk Tax Tracker Food',
            'tagline' => 'Tax Tracker Food in Accra',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ghana',
            'city' => 'Accra',
            'currency' => 'GHS',
            'address' => '224 Oxford Street, Accra, Ghana',
            'timezone' => 'Africa/Accra',
            'locale' => 'en_GH',
            'company_phone' => '+23300000124',
            'company_email' => 'hello@tax-tracker-food.test',
            'whatsapp' => '23300000124',
            'service_area' => 'Accra, Ghana',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'CLEA-0124',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TaxTrackerFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Tax Tracker Food record 1 · Amara Abebe Cleardesk · Cleardesk'],
            [
                'ticket_no' => 'Tax Tracker Food record 1 · Amara Abebe Cleardesk · Cleardesk',
                'table_code' => 'Accra Table 1',
                'cover_count' => 36,
                'money_amount' => 2396.00,
                'window_start' => '2026-12-17 08:15:00',
                'tax_amount' => 2396.00
            ]
        );
        TaxTrackerFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Tax Tracker Food record 2 · Chika Adebayo Cleardesk · Cleardesk'],
            [
                'ticket_no' => 'Tax Tracker Food record 2 · Chika Adebayo Cleardesk · Cleardesk',
                'table_code' => 'Accra Table 2',
                'cover_count' => 41,
                'money_amount' => 2420.00,
                'window_start' => '2026-12-18 09:15:00',
                'tax_amount' => 2420.00
            ]
        );
        TaxTrackerFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Tax Tracker Food record 3 · Kwame Abebe Cleardesk · Cleardesk'],
            [
                'ticket_no' => 'Tax Tracker Food record 3 · Kwame Abebe Cleardesk · Cleardesk',
                'table_code' => 'Accra Table 3',
                'cover_count' => 46,
                'money_amount' => 2444.00,
                'window_start' => '2026-12-19 10:15:00',
                'tax_amount' => 2444.00
            ]
        );
        TaxTrackerFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Tax Tracker Food record 4 · Amina Adebayo Cleardesk · Cleardesk'],
            [
                'ticket_no' => 'Tax Tracker Food record 4 · Amina Adebayo Cleardesk · Cleardesk',
                'table_code' => 'Accra Table 4',
                'cover_count' => 51,
                'money_amount' => 2468.00,
                'window_start' => '2026-12-20 11:15:00',
                'tax_amount' => 2468.00
            ]
        );
        TaxTrackerFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Tax Tracker Food party 1 · Jelani Abebe Cleardesk · Cleardesk'],
            [
                'guest_name' => 'Tax Tracker Food party 1 · Jelani Abebe Cleardesk · Cleardesk',
                'favourite_dish' => 'Accra Favourite dish 1',
                'cover_count' => 36,
                'account_name' => 'Jelani Abebe Cleardesk',
                'phone_no' => 'Accra Phone 1',
                'window_end' => '2026-12-17 08:15:00'
            ]
        );
        TaxTrackerFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Tax Tracker Food party 2 · Zuri Adebayo Cleardesk · Cleardesk'],
            [
                'guest_name' => 'Tax Tracker Food party 2 · Zuri Adebayo Cleardesk · Cleardesk',
                'favourite_dish' => 'Accra Favourite dish 2',
                'cover_count' => 41,
                'account_name' => 'Zuri Adebayo Cleardesk',
                'phone_no' => 'Accra Phone 2',
                'window_end' => '2026-12-18 09:15:00'
            ]
        );
        TaxTrackerFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Tax Tracker Food party 3 · Kofi Abebe Cleardesk · Cleardesk'],
            [
                'guest_name' => 'Tax Tracker Food party 3 · Kofi Abebe Cleardesk · Cleardesk',
                'favourite_dish' => 'Accra Favourite dish 3',
                'cover_count' => 46,
                'account_name' => 'Kofi Abebe Cleardesk',
                'phone_no' => 'Accra Phone 3',
                'window_end' => '2026-12-19 10:15:00'
            ]
        );
        TaxTrackerFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Tax Tracker Food party 4 · Ayo Adebayo Cleardesk · Cleardesk'],
            [
                'guest_name' => 'Tax Tracker Food party 4 · Ayo Adebayo Cleardesk · Cleardesk',
                'favourite_dish' => 'Accra Favourite dish 4',
                'cover_count' => 51,
                'account_name' => 'Ayo Adebayo Cleardesk',
                'phone_no' => 'Accra Phone 4',
                'window_end' => '2026-12-20 11:15:00'
            ]
        );
        TaxTrackerFoodCash::query()->updateOrCreate(
            ['money_title' => 'Tax Tracker Food cash 1 · Imani Abebe Cleardesk · Cleardesk'],
            [
                'money_title' => 'Tax Tracker Food cash 1 · Imani Abebe Cleardesk · Cleardesk',
                'net_amount' => 2418.00,
                'paid_amount' => 2418.00,
                'method_name' => 'cash',
                'currency_code' => 'Accra Currency 1',
                'late_fee' => 2418.00
            ]
        );
        TaxTrackerFoodCash::query()->updateOrCreate(
            ['money_title' => 'Tax Tracker Food cash 2 · Thabo Adebayo Cleardesk · Cleardesk'],
            [
                'money_title' => 'Tax Tracker Food cash 2 · Thabo Adebayo Cleardesk · Cleardesk',
                'net_amount' => 2442.00,
                'paid_amount' => 2442.00,
                'method_name' => 'card',
                'currency_code' => 'Accra Currency 2',
                'late_fee' => 2442.00
            ]
        );
        TaxTrackerFoodCash::query()->updateOrCreate(
            ['money_title' => 'Tax Tracker Food cash 3 · Nia Abebe Cleardesk · Cleardesk'],
            [
                'money_title' => 'Tax Tracker Food cash 3 · Nia Abebe Cleardesk · Cleardesk',
                'net_amount' => 2466.00,
                'paid_amount' => 2466.00,
                'method_name' => 'transfer',
                'currency_code' => 'Accra Currency 3',
                'late_fee' => 2466.00
            ]
        );
        TaxTrackerFoodCash::query()->updateOrCreate(
            ['money_title' => 'Tax Tracker Food cash 4 · Sefu Adebayo Cleardesk · Cleardesk'],
            [
                'money_title' => 'Tax Tracker Food cash 4 · Sefu Adebayo Cleardesk · Cleardesk',
                'net_amount' => 2490.00,
                'paid_amount' => 2490.00,
                'method_name' => 'credit',
                'currency_code' => 'Accra Currency 4',
                'late_fee' => 2490.00
            ]
        );
        TaxTrackerFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Tax Tracker Food crew 1 · Amara Abebe Cleardesk · Cleardesk'],
            [
                'crew_name' => 'Tax Tracker Food crew 1 · Amara Abebe Cleardesk · Cleardesk',
                'phone_no' => 'Accra Phone 1',
                'station_name' => 'Amara Abebe Cleardesk',
                'skill_name' => 'Amara Abebe Cleardesk',
                'crew_note' => 'Tax Tracker Food crew 1 · Amara Abebe Cleardesk · Cleardesk is a restaurant row for Cleardesk in Accra, Ghana. The amount on this row is 2429.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.',
                'language_name' => 'Amara Abebe Cleardesk'
            ]
        );
        TaxTrackerFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Tax Tracker Food crew 2 · Chika Adebayo Cleardesk · Cleardesk'],
            [
                'crew_name' => 'Tax Tracker Food crew 2 · Chika Adebayo Cleardesk · Cleardesk',
                'phone_no' => 'Accra Phone 2',
                'station_name' => 'Chika Adebayo Cleardesk',
                'skill_name' => 'Chika Adebayo Cleardesk',
                'crew_note' => 'Tax Tracker Food crew 2 · Chika Adebayo Cleardesk · Cleardesk is a restaurant row for Cleardesk in Accra, Ghana. The amount on this row is 2453.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.',
                'language_name' => 'Chika Adebayo Cleardesk'
            ]
        );
        TaxTrackerFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Tax Tracker Food crew 3 · Kwame Abebe Cleardesk · Cleardesk'],
            [
                'crew_name' => 'Tax Tracker Food crew 3 · Kwame Abebe Cleardesk · Cleardesk',
                'phone_no' => 'Accra Phone 3',
                'station_name' => 'Kwame Abebe Cleardesk',
                'skill_name' => 'Kwame Abebe Cleardesk',
                'crew_note' => 'Tax Tracker Food crew 3 · Kwame Abebe Cleardesk · Cleardesk is a restaurant row for Cleardesk in Accra, Ghana. The amount on this row is 2477.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.',
                'language_name' => 'Kwame Abebe Cleardesk'
            ]
        );
        TaxTrackerFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Tax Tracker Food crew 4 · Amina Adebayo Cleardesk · Cleardesk'],
            [
                'crew_name' => 'Tax Tracker Food crew 4 · Amina Adebayo Cleardesk · Cleardesk',
                'phone_no' => 'Accra Phone 4',
                'station_name' => 'Amina Adebayo Cleardesk',
                'skill_name' => 'Amina Adebayo Cleardesk',
                'crew_note' => 'Tax Tracker Food crew 4 · Amina Adebayo Cleardesk · Cleardesk is a restaurant row for Cleardesk in Accra, Ghana. The amount on this row is 2501.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.',
                'language_name' => 'Amina Adebayo Cleardesk'
            ]
        );
        TaxTrackerFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Tax Tracker Food supply 1 · Jelani Abebe Cleardesk · Cleardesk'],
            [
                'supplier_name' => 'Tax Tracker Food supply 1 · Jelani Abebe Cleardesk · Cleardesk',
                'lead_days' => 36,
                'next_delivery' => '2026-12-17',
                'quality_ok' => true,
                'warehouse_name' => 'Jelani Abebe Cleardesk',
                'supply_note' => 'Tax Tracker Food supply 1 · Jelani Abebe Cleardesk · Cleardesk is a restaurant row for Cleardesk in Accra, Ghana. The amount on this row is 2440.00 GHS. It belongs on the Suppliers · Tax Tracker Food book and is not reused by another application.'
            ]
        );
        TaxTrackerFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Tax Tracker Food supply 2 · Zuri Adebayo Cleardesk · Cleardesk'],
            [
                'supplier_name' => 'Tax Tracker Food supply 2 · Zuri Adebayo Cleardesk · Cleardesk',
                'lead_days' => 41,
                'next_delivery' => '2026-12-18',
                'quality_ok' => false,
                'warehouse_name' => 'Zuri Adebayo Cleardesk',
                'supply_note' => 'Tax Tracker Food supply 2 · Zuri Adebayo Cleardesk · Cleardesk is a restaurant row for Cleardesk in Accra, Ghana. The amount on this row is 2464.00 GHS. It belongs on the Suppliers · Tax Tracker Food book and is not reused by another application.'
            ]
        );
        TaxTrackerFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Tax Tracker Food supply 3 · Kofi Abebe Cleardesk · Cleardesk'],
            [
                'supplier_name' => 'Tax Tracker Food supply 3 · Kofi Abebe Cleardesk · Cleardesk',
                'lead_days' => 46,
                'next_delivery' => '2026-12-19',
                'quality_ok' => true,
                'warehouse_name' => 'Kofi Abebe Cleardesk',
                'supply_note' => 'Tax Tracker Food supply 3 · Kofi Abebe Cleardesk · Cleardesk is a restaurant row for Cleardesk in Accra, Ghana. The amount on this row is 2488.00 GHS. It belongs on the Suppliers · Tax Tracker Food book and is not reused by another application.'
            ]
        );
        TaxTrackerFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Tax Tracker Food supply 4 · Ayo Adebayo Cleardesk · Cleardesk'],
            [
                'supplier_name' => 'Tax Tracker Food supply 4 · Ayo Adebayo Cleardesk · Cleardesk',
                'lead_days' => 51,
                'next_delivery' => '2026-12-20',
                'quality_ok' => false,
                'warehouse_name' => 'Ayo Adebayo Cleardesk',
                'supply_note' => 'Tax Tracker Food supply 4 · Ayo Adebayo Cleardesk · Cleardesk is a restaurant row for Cleardesk in Accra, Ghana. The amount on this row is 2512.00 GHS. It belongs on the Suppliers · Tax Tracker Food book and is not reused by another application.'
            ]
        );
        TaxTrackerFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Tax Tracker Food diary 1 · Imani Abebe Cleardesk · Cleardesk'],
            [
                'entry_title' => 'Tax Tracker Food diary 1 · Imani Abebe Cleardesk · Cleardesk',
                'follow_up_on' => '2026-12-17',
                'minutes_spent' => 36,
                'cost_impact' => 2451.00,
                'public_flag' => true,
                'next_step' => 'Accra Next step 1'
            ]
        );
        TaxTrackerFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Tax Tracker Food diary 2 · Thabo Adebayo Cleardesk · Cleardesk'],
            [
                'entry_title' => 'Tax Tracker Food diary 2 · Thabo Adebayo Cleardesk · Cleardesk',
                'follow_up_on' => '2026-12-18',
                'minutes_spent' => 41,
                'cost_impact' => 2475.00,
                'public_flag' => false,
                'next_step' => 'Accra Next step 2'
            ]
        );
        TaxTrackerFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Tax Tracker Food diary 3 · Nia Abebe Cleardesk · Cleardesk'],
            [
                'entry_title' => 'Tax Tracker Food diary 3 · Nia Abebe Cleardesk · Cleardesk',
                'follow_up_on' => '2026-12-19',
                'minutes_spent' => 46,
                'cost_impact' => 2499.00,
                'public_flag' => true,
                'next_step' => 'Accra Next step 3'
            ]
        );
        TaxTrackerFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Tax Tracker Food diary 4 · Sefu Adebayo Cleardesk · Cleardesk'],
            [
                'entry_title' => 'Tax Tracker Food diary 4 · Sefu Adebayo Cleardesk · Cleardesk',
                'follow_up_on' => '2026-12-20',
                'minutes_spent' => 51,
                'cost_impact' => 2523.00,
                'public_flag' => false,
                'next_step' => 'Accra Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'tax-tracker-food-open'],
            [
                'title' => 'How Cleardesk opens Tax Tracker Food',
                'excerpt' => 'Tax Tracker Food at Cleardesk is how a Accra kitchen opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Cleardesk in Accra runs Tax Tracker Food from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'tax-tracker-food-monday'],
            [
                'title' => 'Tax Tracker Food Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Tax Tracker Food, then Money · Cleardesk, then Diary · Cleardesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
