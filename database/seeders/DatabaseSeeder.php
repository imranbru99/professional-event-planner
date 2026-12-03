<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalEventPlannerRecord;
use App\Models\ProfessionalEventPlannerParty;
use App\Models\ProfessionalEventPlannerCash;
use App\Models\ProfessionalEventPlannerCrew;
use App\Models\ProfessionalEventPlannerSupply;
use App\Models\ProfessionalEventPlannerDiary;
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
                'name' => 'Nimbusgate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6600000640',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-event-planner.test'],
            [
                'name' => 'Hana Pham Nimbusgate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+66000006401',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-event-planner.test'],
            [
                'name' => 'Kenji Tan Nimbusgate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+66000006402',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nimbusgate',
            'legal_name' => 'Nimbusgate Professional Event Planner',
            'tagline' => 'Professional Event Planner in Bangkok',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Thailand',
            'city' => 'Bangkok',
            'currency' => 'THB',
            'address' => '740 Sukhumvit, Bangkok, Thailand',
            'timezone' => 'Asia/Bangkok',
            'locale' => 'th_TH',
            'company_phone' => '+6600000640',
            'company_email' => 'hello@professional-event-planner.test',
            'whatsapp' => '6600000640',
            'service_area' => 'Bangkok, Thailand',
            'tax_name' => 'VAT',
            'tax_rate' => '7',
            'invoice_prefix' => 'NIMB-0640',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalEventPlannerRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Event Planner record 1 · Hana Pham Nimbusgate · Nimbusgate'],
            [
                'matter_code' => 'Professional Event Planner record 1 · Hana Pham Nimbusgate · Nimbusgate',
                'opened_on' => '2026-12-20',
                'hours_logged' => 2600.00,
                'due_on' => '2026-12-20',
                'matter_note' => 'Professional Event Planner record 1 · Hana Pham Nimbusgate · Nimbusgate is a professional services row for Nimbusgate in Bangkok, Thailand. The amount on this row is 2600.00 THB. It belongs on the Professional Event Planner book and is not reused by another application.',
                'window_start' => '2026-12-20 08:15:00'
            ]
        );
        ProfessionalEventPlannerRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Event Planner record 2 · Kenji Tan Nimbusgate · Nimbusgate'],
            [
                'matter_code' => 'Professional Event Planner record 2 · Kenji Tan Nimbusgate · Nimbusgate',
                'opened_on' => '2026-12-21',
                'hours_logged' => 2624.00,
                'due_on' => '2026-12-21',
                'matter_note' => 'Professional Event Planner record 2 · Kenji Tan Nimbusgate · Nimbusgate is a professional services row for Nimbusgate in Bangkok, Thailand. The amount on this row is 2624.00 THB. It belongs on the Professional Event Planner book and is not reused by another application.',
                'window_start' => '2026-12-21 09:15:00'
            ]
        );
        ProfessionalEventPlannerRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Event Planner record 3 · Mei Pham Nimbusgate · Nimbusgate'],
            [
                'matter_code' => 'Professional Event Planner record 3 · Mei Pham Nimbusgate · Nimbusgate',
                'opened_on' => '2026-12-22',
                'hours_logged' => 2648.00,
                'due_on' => '2026-12-22',
                'matter_note' => 'Professional Event Planner record 3 · Mei Pham Nimbusgate · Nimbusgate is a professional services row for Nimbusgate in Bangkok, Thailand. The amount on this row is 2648.00 THB. It belongs on the Professional Event Planner book and is not reused by another application.',
                'window_start' => '2026-12-22 10:15:00'
            ]
        );
        ProfessionalEventPlannerRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Event Planner record 4 · Sora Tan Nimbusgate · Nimbusgate'],
            [
                'matter_code' => 'Professional Event Planner record 4 · Sora Tan Nimbusgate · Nimbusgate',
                'opened_on' => '2026-12-23',
                'hours_logged' => 2672.00,
                'due_on' => '2026-12-23',
                'matter_note' => 'Professional Event Planner record 4 · Sora Tan Nimbusgate · Nimbusgate is a professional services row for Nimbusgate in Bangkok, Thailand. The amount on this row is 2672.00 THB. It belongs on the Professional Event Planner book and is not reused by another application.',
                'window_start' => '2026-12-23 11:15:00'
            ]
        );
        ProfessionalEventPlannerParty::query()->updateOrCreate(
            ['account_name' => 'Professional Event Planner party 1 · Minh Pham Nimbusgate · Nimbusgate'],
            [
                'account_name' => 'Professional Event Planner party 1 · Minh Pham Nimbusgate · Nimbusgate',
                'contact_name' => 'Minh Pham Nimbusgate',
                'reference_code' => 'Bangkok Reference 1',
                'window_end' => '2026-12-20 08:15:00',
                'tax_amount' => 2611.00,
                'renewal_on' => '2026-12-20'
            ]
        );
        ProfessionalEventPlannerParty::query()->updateOrCreate(
            ['account_name' => 'Professional Event Planner party 2 · Aya Tan Nimbusgate · Nimbusgate'],
            [
                'account_name' => 'Professional Event Planner party 2 · Aya Tan Nimbusgate · Nimbusgate',
                'contact_name' => 'Aya Tan Nimbusgate',
                'reference_code' => 'Bangkok Reference 2',
                'window_end' => '2026-12-21 09:15:00',
                'tax_amount' => 2635.00,
                'renewal_on' => '2026-12-21'
            ]
        );
        ProfessionalEventPlannerParty::query()->updateOrCreate(
            ['account_name' => 'Professional Event Planner party 3 · Wei Pham Nimbusgate · Nimbusgate'],
            [
                'account_name' => 'Professional Event Planner party 3 · Wei Pham Nimbusgate · Nimbusgate',
                'contact_name' => 'Wei Pham Nimbusgate',
                'reference_code' => 'Bangkok Reference 3',
                'window_end' => '2026-12-22 10:15:00',
                'tax_amount' => 2659.00,
                'renewal_on' => '2026-12-22'
            ]
        );
        ProfessionalEventPlannerParty::query()->updateOrCreate(
            ['account_name' => 'Professional Event Planner party 4 · Haruto Tan Nimbusgate · Nimbusgate'],
            [
                'account_name' => 'Professional Event Planner party 4 · Haruto Tan Nimbusgate · Nimbusgate',
                'contact_name' => 'Haruto Tan Nimbusgate',
                'reference_code' => 'Bangkok Reference 4',
                'window_end' => '2026-12-23 11:15:00',
                'tax_amount' => 2683.00,
                'renewal_on' => '2026-12-23'
            ]
        );
        ProfessionalEventPlannerCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Event Planner cash 1 · Linh Pham Nimbusgate · Nimbusgate'],
            [
                'payer_name' => 'Professional Event Planner cash 1 · Linh Pham Nimbusgate · Nimbusgate',
                'issued_on' => '2026-12-20',
                'due_on' => '2026-12-20',
                'paid_amount' => 2622.00,
                'money_state' => 'draft',
                'money_note' => 'Professional Event Planner cash 1 · Linh Pham Nimbusgate · Nimbusgate is a professional services row for Nimbusgate in Bangkok, Thailand. The amount on this row is 2622.00 THB. It belongs on the Money · Nimbusgate book and is not reused by another application.'
            ]
        );
        ProfessionalEventPlannerCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Event Planner cash 2 · Jiwoo Tan Nimbusgate · Nimbusgate'],
            [
                'payer_name' => 'Professional Event Planner cash 2 · Jiwoo Tan Nimbusgate · Nimbusgate',
                'issued_on' => '2026-12-21',
                'due_on' => '2026-12-21',
                'paid_amount' => 2646.00,
                'money_state' => 'sent',
                'money_note' => 'Professional Event Planner cash 2 · Jiwoo Tan Nimbusgate · Nimbusgate is a professional services row for Nimbusgate in Bangkok, Thailand. The amount on this row is 2646.00 THB. It belongs on the Money · Nimbusgate book and is not reused by another application.'
            ]
        );
        ProfessionalEventPlannerCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Event Planner cash 3 · An Pham Nimbusgate · Nimbusgate'],
            [
                'payer_name' => 'Professional Event Planner cash 3 · An Pham Nimbusgate · Nimbusgate',
                'issued_on' => '2026-12-22',
                'due_on' => '2026-12-22',
                'paid_amount' => 2670.00,
                'money_state' => 'partial',
                'money_note' => 'Professional Event Planner cash 3 · An Pham Nimbusgate · Nimbusgate is a professional services row for Nimbusgate in Bangkok, Thailand. The amount on this row is 2670.00 THB. It belongs on the Money · Nimbusgate book and is not reused by another application.'
            ]
        );
        ProfessionalEventPlannerCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Event Planner cash 4 · Riku Tan Nimbusgate · Nimbusgate'],
            [
                'payer_name' => 'Professional Event Planner cash 4 · Riku Tan Nimbusgate · Nimbusgate',
                'issued_on' => '2026-12-23',
                'due_on' => '2026-12-23',
                'paid_amount' => 2694.00,
                'money_state' => 'paid',
                'money_note' => 'Professional Event Planner cash 4 · Riku Tan Nimbusgate · Nimbusgate is a professional services row for Nimbusgate in Bangkok, Thailand. The amount on this row is 2694.00 THB. It belongs on the Money · Nimbusgate book and is not reused by another application.'
            ]
        );
        ProfessionalEventPlannerCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Event Planner crew 1 · Hana Pham Nimbusgate · Nimbusgate'],
            [
                'role_title' => 'Professional Event Planner crew 1 · Hana Pham Nimbusgate · Nimbusgate',
                'shift_name' => 'open',
                'phone_no' => 'Bangkok Phone 1',
                'hired_on' => '2026-12-20',
                'skill_name' => 'Hana Pham Nimbusgate',
                'overtime_ok' => true
            ]
        );
        ProfessionalEventPlannerCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Event Planner crew 2 · Kenji Tan Nimbusgate · Nimbusgate'],
            [
                'role_title' => 'Professional Event Planner crew 2 · Kenji Tan Nimbusgate · Nimbusgate',
                'shift_name' => 'mid',
                'phone_no' => 'Bangkok Phone 2',
                'hired_on' => '2026-12-21',
                'skill_name' => 'Kenji Tan Nimbusgate',
                'overtime_ok' => false
            ]
        );
        ProfessionalEventPlannerCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Event Planner crew 3 · Mei Pham Nimbusgate · Nimbusgate'],
            [
                'role_title' => 'Professional Event Planner crew 3 · Mei Pham Nimbusgate · Nimbusgate',
                'shift_name' => 'close',
                'phone_no' => 'Bangkok Phone 3',
                'hired_on' => '2026-12-22',
                'skill_name' => 'Mei Pham Nimbusgate',
                'overtime_ok' => true
            ]
        );
        ProfessionalEventPlannerCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Event Planner crew 4 · Sora Tan Nimbusgate · Nimbusgate'],
            [
                'role_title' => 'Professional Event Planner crew 4 · Sora Tan Nimbusgate · Nimbusgate',
                'shift_name' => 'night',
                'phone_no' => 'Bangkok Phone 4',
                'hired_on' => '2026-12-23',
                'skill_name' => 'Sora Tan Nimbusgate',
                'overtime_ok' => false
            ]
        );
        ProfessionalEventPlannerSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Event Planner supply 1 · Minh Pham Nimbusgate · Nimbusgate'],
            [
                'item_name' => 'Professional Event Planner supply 1 · Minh Pham Nimbusgate · Nimbusgate',
                'sku_code' => 'Bangkok Supplier SKU 1',
                'last_cost' => 2644.00,
                'quality_ok' => true,
                'warehouse_name' => 'Minh Pham Nimbusgate',
                'tax_number' => 'Bangkok Tax number 1'
            ]
        );
        ProfessionalEventPlannerSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Event Planner supply 2 · Aya Tan Nimbusgate · Nimbusgate'],
            [
                'item_name' => 'Professional Event Planner supply 2 · Aya Tan Nimbusgate · Nimbusgate',
                'sku_code' => 'Bangkok Supplier SKU 2',
                'last_cost' => 2668.00,
                'quality_ok' => false,
                'warehouse_name' => 'Aya Tan Nimbusgate',
                'tax_number' => 'Bangkok Tax number 2'
            ]
        );
        ProfessionalEventPlannerSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Event Planner supply 3 · Wei Pham Nimbusgate · Nimbusgate'],
            [
                'item_name' => 'Professional Event Planner supply 3 · Wei Pham Nimbusgate · Nimbusgate',
                'sku_code' => 'Bangkok Supplier SKU 3',
                'last_cost' => 2692.00,
                'quality_ok' => true,
                'warehouse_name' => 'Wei Pham Nimbusgate',
                'tax_number' => 'Bangkok Tax number 3'
            ]
        );
        ProfessionalEventPlannerSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Event Planner supply 4 · Haruto Tan Nimbusgate · Nimbusgate'],
            [
                'item_name' => 'Professional Event Planner supply 4 · Haruto Tan Nimbusgate · Nimbusgate',
                'sku_code' => 'Bangkok Supplier SKU 4',
                'last_cost' => 2716.00,
                'quality_ok' => false,
                'warehouse_name' => 'Haruto Tan Nimbusgate',
                'tax_number' => 'Bangkok Tax number 4'
            ]
        );
        ProfessionalEventPlannerDiary::query()->updateOrCreate(
            ['witness_name' => 'Professional Event Planner diary 1 · Linh Pham Nimbusgate · Nimbusgate'],
            [
                'witness_name' => 'Professional Event Planner diary 1 · Linh Pham Nimbusgate · Nimbusgate',
                'cost_impact' => 2655.00,
                'happened_on' => '2026-12-20',
                'happened_at' => '2026-12-20 08:15:00',
                'closed_flag' => true,
                'entry_body' => 'Professional Event Planner diary 1 · Linh Pham Nimbusgate · Nimbusgate is a professional services row for Nimbusgate in Bangkok, Thailand. The amount on this row is 2655.00 THB. It belongs on the Diary · Nimbusgate book and is not reused by another application.'
            ]
        );
        ProfessionalEventPlannerDiary::query()->updateOrCreate(
            ['witness_name' => 'Professional Event Planner diary 2 · Jiwoo Tan Nimbusgate · Nimbusgate'],
            [
                'witness_name' => 'Professional Event Planner diary 2 · Jiwoo Tan Nimbusgate · Nimbusgate',
                'cost_impact' => 2679.00,
                'happened_on' => '2026-12-21',
                'happened_at' => '2026-12-21 09:15:00',
                'closed_flag' => false,
                'entry_body' => 'Professional Event Planner diary 2 · Jiwoo Tan Nimbusgate · Nimbusgate is a professional services row for Nimbusgate in Bangkok, Thailand. The amount on this row is 2679.00 THB. It belongs on the Diary · Nimbusgate book and is not reused by another application.'
            ]
        );
        ProfessionalEventPlannerDiary::query()->updateOrCreate(
            ['witness_name' => 'Professional Event Planner diary 3 · An Pham Nimbusgate · Nimbusgate'],
            [
                'witness_name' => 'Professional Event Planner diary 3 · An Pham Nimbusgate · Nimbusgate',
                'cost_impact' => 2703.00,
                'happened_on' => '2026-12-22',
                'happened_at' => '2026-12-22 10:15:00',
                'closed_flag' => true,
                'entry_body' => 'Professional Event Planner diary 3 · An Pham Nimbusgate · Nimbusgate is a professional services row for Nimbusgate in Bangkok, Thailand. The amount on this row is 2703.00 THB. It belongs on the Diary · Nimbusgate book and is not reused by another application.'
            ]
        );
        ProfessionalEventPlannerDiary::query()->updateOrCreate(
            ['witness_name' => 'Professional Event Planner diary 4 · Riku Tan Nimbusgate · Nimbusgate'],
            [
                'witness_name' => 'Professional Event Planner diary 4 · Riku Tan Nimbusgate · Nimbusgate',
                'cost_impact' => 2727.00,
                'happened_on' => '2026-12-23',
                'happened_at' => '2026-12-23 11:15:00',
                'closed_flag' => false,
                'entry_body' => 'Professional Event Planner diary 4 · Riku Tan Nimbusgate · Nimbusgate is a professional services row for Nimbusgate in Bangkok, Thailand. The amount on this row is 2727.00 THB. It belongs on the Diary · Nimbusgate book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-event-planner-open'],
            [
                'title' => 'How Nimbusgate opens Professional Event Planner',
                'excerpt' => 'Nimbusgate in Bangkok: For professional services in Bangkok, Nimbusgate uses Professional Event Planner instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Nimbusgate in Bangkok runs Professional Event Planner from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-event-planner-monday'],
            [
                'title' => 'Professional Event Planner Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional Event Planner, then Money · Nimbusgate, then Diary · Nimbusgate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
