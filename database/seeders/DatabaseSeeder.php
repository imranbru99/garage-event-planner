<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\GarageEventPlannerRecord;
use App\Models\GarageEventPlannerParty;
use App\Models\GarageEventPlannerCash;
use App\Models\GarageEventPlannerCrew;
use App\Models\GarageEventPlannerSupply;
use App\Models\GarageEventPlannerDiary;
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
                'name' => 'Civicbarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23300000768',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@garage-event-planner.test'],
            [
                'name' => 'Amara Bello Civicbarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+233000007681',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@garage-event-planner.test'],
            [
                'name' => 'Chika Diallo Civicbarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+233000007682',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Civicbarn',
            'legal_name' => 'Civicbarn Garage Event Planner',
            'tagline' => 'Garage Event Planner in Accra',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ghana',
            'city' => 'Accra',
            'currency' => 'GHS',
            'address' => '868 Oxford Street, Accra, Ghana',
            'timezone' => 'Africa/Accra',
            'locale' => 'en_GH',
            'company_phone' => '+23300000768',
            'company_email' => 'hello@garage-event-planner.test',
            'whatsapp' => '23300000768',
            'service_area' => 'Accra, Ghana',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'CIVI-0768',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                GarageEventPlannerRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Event Planner record 1 · Amara Bello Civicbarn · Civicbarn'],
            [
                'job_card' => 'Garage Event Planner record 1 · Amara Bello Civicbarn · Civicbarn',
                'plate_no' => 'Accra Plate 1',
                'due_on' => '2026-12-13',
                'window_start' => '2026-12-13 08:15:00',
                'external_ref' => 'Accra External reference 1',
                'sequence_no' => 50
            ]
        );
        GarageEventPlannerRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Event Planner record 2 · Chika Diallo Civicbarn · Civicbarn'],
            [
                'job_card' => 'Garage Event Planner record 2 · Chika Diallo Civicbarn · Civicbarn',
                'plate_no' => 'Accra Plate 2',
                'due_on' => '2026-12-14',
                'window_start' => '2026-12-14 09:15:00',
                'external_ref' => 'Accra External reference 2',
                'sequence_no' => 55
            ]
        );
        GarageEventPlannerRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Event Planner record 3 · Kwame Bello Civicbarn · Civicbarn'],
            [
                'job_card' => 'Garage Event Planner record 3 · Kwame Bello Civicbarn · Civicbarn',
                'plate_no' => 'Accra Plate 3',
                'due_on' => '2026-12-15',
                'window_start' => '2026-12-15 10:15:00',
                'external_ref' => 'Accra External reference 3',
                'sequence_no' => 60
            ]
        );
        GarageEventPlannerRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Event Planner record 4 · Amina Diallo Civicbarn · Civicbarn'],
            [
                'job_card' => 'Garage Event Planner record 4 · Amina Diallo Civicbarn · Civicbarn',
                'plate_no' => 'Accra Plate 4',
                'due_on' => '2026-12-16',
                'window_start' => '2026-12-16 11:15:00',
                'external_ref' => 'Accra External reference 4',
                'sequence_no' => 65
            ]
        );
        GarageEventPlannerParty::query()->updateOrCreate(
            ['account_name' => 'Garage Event Planner party 1 · Jelani Bello Civicbarn · Civicbarn'],
            [
                'account_name' => 'Garage Event Planner party 1 · Jelani Bello Civicbarn · Civicbarn',
                'contact_name' => 'Jelani Bello Civicbarn',
                'priority_band' => 'low',
                'channel_name' => 'Jelani Bello Civicbarn',
                'handler_name' => 'Jelani Bello Civicbarn',
                'approved_flag' => true
            ]
        );
        GarageEventPlannerParty::query()->updateOrCreate(
            ['account_name' => 'Garage Event Planner party 2 · Zuri Diallo Civicbarn · Civicbarn'],
            [
                'account_name' => 'Garage Event Planner party 2 · Zuri Diallo Civicbarn · Civicbarn',
                'contact_name' => 'Zuri Diallo Civicbarn',
                'priority_band' => 'normal',
                'channel_name' => 'Zuri Diallo Civicbarn',
                'handler_name' => 'Zuri Diallo Civicbarn',
                'approved_flag' => false
            ]
        );
        GarageEventPlannerParty::query()->updateOrCreate(
            ['account_name' => 'Garage Event Planner party 3 · Kofi Bello Civicbarn · Civicbarn'],
            [
                'account_name' => 'Garage Event Planner party 3 · Kofi Bello Civicbarn · Civicbarn',
                'contact_name' => 'Kofi Bello Civicbarn',
                'priority_band' => 'high',
                'channel_name' => 'Kofi Bello Civicbarn',
                'handler_name' => 'Kofi Bello Civicbarn',
                'approved_flag' => true
            ]
        );
        GarageEventPlannerParty::query()->updateOrCreate(
            ['account_name' => 'Garage Event Planner party 4 · Ayo Diallo Civicbarn · Civicbarn'],
            [
                'account_name' => 'Garage Event Planner party 4 · Ayo Diallo Civicbarn · Civicbarn',
                'contact_name' => 'Ayo Diallo Civicbarn',
                'priority_band' => 'urgent',
                'channel_name' => 'Ayo Diallo Civicbarn',
                'handler_name' => 'Ayo Diallo Civicbarn',
                'approved_flag' => false
            ]
        );
        GarageEventPlannerCash::query()->updateOrCreate(
            ['currency_code' => 'Garage Event Planner cash 1 · Imani Bello Civicbarn · Civicbarn'],
            [
                'currency_code' => 'Garage Event Planner cash 1 · Imani Bello Civicbarn · Civicbarn',
                'issued_on' => '2026-12-13',
                'due_on' => '2026-12-13',
                'paid_amount' => 254.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        GarageEventPlannerCash::query()->updateOrCreate(
            ['currency_code' => 'Garage Event Planner cash 2 · Thabo Diallo Civicbarn · Civicbarn'],
            [
                'currency_code' => 'Garage Event Planner cash 2 · Thabo Diallo Civicbarn · Civicbarn',
                'issued_on' => '2026-12-14',
                'due_on' => '2026-12-14',
                'paid_amount' => 278.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        GarageEventPlannerCash::query()->updateOrCreate(
            ['currency_code' => 'Garage Event Planner cash 3 · Nia Bello Civicbarn · Civicbarn'],
            [
                'currency_code' => 'Garage Event Planner cash 3 · Nia Bello Civicbarn · Civicbarn',
                'issued_on' => '2026-12-15',
                'due_on' => '2026-12-15',
                'paid_amount' => 302.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        GarageEventPlannerCash::query()->updateOrCreate(
            ['currency_code' => 'Garage Event Planner cash 4 · Sefu Diallo Civicbarn · Civicbarn'],
            [
                'currency_code' => 'Garage Event Planner cash 4 · Sefu Diallo Civicbarn · Civicbarn',
                'issued_on' => '2026-12-16',
                'due_on' => '2026-12-16',
                'paid_amount' => 326.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        GarageEventPlannerCrew::query()->updateOrCreate(
            ['language_name' => 'Garage Event Planner crew 1 · Amara Bello Civicbarn · Civicbarn'],
            [
                'language_name' => 'Garage Event Planner crew 1 · Amara Bello Civicbarn · Civicbarn',
                'shift_name' => 'open',
                'hourly_rate' => 265.00,
                'active_crew' => true,
                'overtime_ok' => true,
                'crew_note' => 'Garage Event Planner crew 1 · Amara Bello Civicbarn · Civicbarn is a automotive row for Civicbarn in Accra, Ghana. The amount on this row is 265.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.'
            ]
        );
        GarageEventPlannerCrew::query()->updateOrCreate(
            ['language_name' => 'Garage Event Planner crew 2 · Chika Diallo Civicbarn · Civicbarn'],
            [
                'language_name' => 'Garage Event Planner crew 2 · Chika Diallo Civicbarn · Civicbarn',
                'shift_name' => 'mid',
                'hourly_rate' => 289.00,
                'active_crew' => false,
                'overtime_ok' => false,
                'crew_note' => 'Garage Event Planner crew 2 · Chika Diallo Civicbarn · Civicbarn is a automotive row for Civicbarn in Accra, Ghana. The amount on this row is 289.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.'
            ]
        );
        GarageEventPlannerCrew::query()->updateOrCreate(
            ['language_name' => 'Garage Event Planner crew 3 · Kwame Bello Civicbarn · Civicbarn'],
            [
                'language_name' => 'Garage Event Planner crew 3 · Kwame Bello Civicbarn · Civicbarn',
                'shift_name' => 'close',
                'hourly_rate' => 313.00,
                'active_crew' => true,
                'overtime_ok' => true,
                'crew_note' => 'Garage Event Planner crew 3 · Kwame Bello Civicbarn · Civicbarn is a automotive row for Civicbarn in Accra, Ghana. The amount on this row is 313.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.'
            ]
        );
        GarageEventPlannerCrew::query()->updateOrCreate(
            ['language_name' => 'Garage Event Planner crew 4 · Amina Diallo Civicbarn · Civicbarn'],
            [
                'language_name' => 'Garage Event Planner crew 4 · Amina Diallo Civicbarn · Civicbarn',
                'shift_name' => 'night',
                'hourly_rate' => 337.00,
                'active_crew' => false,
                'overtime_ok' => false,
                'crew_note' => 'Garage Event Planner crew 4 · Amina Diallo Civicbarn · Civicbarn is a automotive row for Civicbarn in Accra, Ghana. The amount on this row is 337.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.'
            ]
        );
        GarageEventPlannerSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Event Planner supply 1 · Jelani Bello Civicbarn · Civicbarn'],
            [
                'sku_code' => 'Garage Event Planner supply 1 · Jelani Bello Civicbarn · Civicbarn',
                'last_cost' => 276.00,
                'lead_days' => 50,
                'preferred' => true,
                'quality_ok' => true,
                'supply_note' => 'Garage Event Planner supply 1 · Jelani Bello Civicbarn · Civicbarn is a automotive row for Civicbarn in Accra, Ghana. The amount on this row is 276.00 GHS. It belongs on the Suppliers · Garage Event Planner book and is not reused by another application.'
            ]
        );
        GarageEventPlannerSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Event Planner supply 2 · Zuri Diallo Civicbarn · Civicbarn'],
            [
                'sku_code' => 'Garage Event Planner supply 2 · Zuri Diallo Civicbarn · Civicbarn',
                'last_cost' => 300.00,
                'lead_days' => 55,
                'preferred' => false,
                'quality_ok' => false,
                'supply_note' => 'Garage Event Planner supply 2 · Zuri Diallo Civicbarn · Civicbarn is a automotive row for Civicbarn in Accra, Ghana. The amount on this row is 300.00 GHS. It belongs on the Suppliers · Garage Event Planner book and is not reused by another application.'
            ]
        );
        GarageEventPlannerSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Event Planner supply 3 · Kofi Bello Civicbarn · Civicbarn'],
            [
                'sku_code' => 'Garage Event Planner supply 3 · Kofi Bello Civicbarn · Civicbarn',
                'last_cost' => 324.00,
                'lead_days' => 60,
                'preferred' => true,
                'quality_ok' => true,
                'supply_note' => 'Garage Event Planner supply 3 · Kofi Bello Civicbarn · Civicbarn is a automotive row for Civicbarn in Accra, Ghana. The amount on this row is 324.00 GHS. It belongs on the Suppliers · Garage Event Planner book and is not reused by another application.'
            ]
        );
        GarageEventPlannerSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Event Planner supply 4 · Ayo Diallo Civicbarn · Civicbarn'],
            [
                'sku_code' => 'Garage Event Planner supply 4 · Ayo Diallo Civicbarn · Civicbarn',
                'last_cost' => 348.00,
                'lead_days' => 65,
                'preferred' => false,
                'quality_ok' => false,
                'supply_note' => 'Garage Event Planner supply 4 · Ayo Diallo Civicbarn · Civicbarn is a automotive row for Civicbarn in Accra, Ghana. The amount on this row is 348.00 GHS. It belongs on the Suppliers · Garage Event Planner book and is not reused by another application.'
            ]
        );
        GarageEventPlannerDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Event Planner diary 1 · Imani Bello Civicbarn · Civicbarn'],
            [
                'location_name' => 'Garage Event Planner diary 1 · Imani Bello Civicbarn · Civicbarn',
                'closed_flag' => true,
                'attachment_ref' => 'Accra File reference 1',
                'minutes_spent' => 50,
                'next_step' => 'Accra Next step 1',
                'happened_at' => '2026-12-13 08:15:00'
            ]
        );
        GarageEventPlannerDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Event Planner diary 2 · Thabo Diallo Civicbarn · Civicbarn'],
            [
                'location_name' => 'Garage Event Planner diary 2 · Thabo Diallo Civicbarn · Civicbarn',
                'closed_flag' => false,
                'attachment_ref' => 'Accra File reference 2',
                'minutes_spent' => 55,
                'next_step' => 'Accra Next step 2',
                'happened_at' => '2026-12-14 09:15:00'
            ]
        );
        GarageEventPlannerDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Event Planner diary 3 · Nia Bello Civicbarn · Civicbarn'],
            [
                'location_name' => 'Garage Event Planner diary 3 · Nia Bello Civicbarn · Civicbarn',
                'closed_flag' => true,
                'attachment_ref' => 'Accra File reference 3',
                'minutes_spent' => 60,
                'next_step' => 'Accra Next step 3',
                'happened_at' => '2026-12-15 10:15:00'
            ]
        );
        GarageEventPlannerDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Event Planner diary 4 · Sefu Diallo Civicbarn · Civicbarn'],
            [
                'location_name' => 'Garage Event Planner diary 4 · Sefu Diallo Civicbarn · Civicbarn',
                'closed_flag' => false,
                'attachment_ref' => 'Accra File reference 4',
                'minutes_spent' => 65,
                'next_step' => 'Accra Next step 4',
                'happened_at' => '2026-12-16 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'garage-event-planner-open'],
            [
                'title' => 'How Civicbarn opens Garage Event Planner',
                'excerpt' => 'For automotive in Accra, Civicbarn uses Garage Event Planner instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Civicbarn in Accra runs Garage Event Planner from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'garage-event-planner-monday'],
            [
                'title' => 'Garage Event Planner Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Garage Event Planner, then Money · Civicbarn, then Diary · Civicbarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
