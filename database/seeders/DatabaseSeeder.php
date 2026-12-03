<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SalonBudgetRecord;
use App\Models\SalonBudgetParty;
use App\Models\SalonBudgetCash;
use App\Models\SalonBudgetCrew;
use App\Models\SalonBudgetSupply;
use App\Models\SalonBudgetDiary;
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
                'name' => 'Orchardfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+88000000691',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@salon-budget.test'],
            [
                'name' => 'Amina Rahman Orchardfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+880000006911',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@salon-budget.test'],
            [
                'name' => 'Yusuf Khan Orchardfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+880000006912',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Orchardfield',
            'legal_name' => 'Orchardfield Salon Budget',
            'tagline' => 'Salon Budget in Dhaka',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Bangladesh',
            'city' => 'Dhaka',
            'currency' => 'BDT',
            'address' => '791 Gulshan Avenue, Dhaka, Bangladesh',
            'timezone' => 'Asia/Dhaka',
            'locale' => 'bn_BD',
            'company_phone' => '+88000000691',
            'company_email' => 'hello@salon-budget.test',
            'whatsapp' => '88000000691',
            'service_area' => 'Dhaka, Bangladesh',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'ORCH-0691',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SalonBudgetRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Budget record 1 · Amina Rahman Orchardfield · Orchardfield'],
            [
                'service_name' => 'Salon Budget record 1 · Amina Rahman Orchardfield · Orchardfield',
                'stylist_name' => 'Amina Rahman Orchardfield',
                'service_price' => 3569.00,
                'budget_name' => 'Amina Rahman Orchardfield',
                'variance_amt' => 3569.00,
                'renewal_on' => '2026-12-17'
            ]
        );
        SalonBudgetRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Budget record 2 · Yusuf Khan Orchardfield · Orchardfield'],
            [
                'service_name' => 'Salon Budget record 2 · Yusuf Khan Orchardfield · Orchardfield',
                'stylist_name' => 'Yusuf Khan Orchardfield',
                'service_price' => 3593.00,
                'budget_name' => 'Yusuf Khan Orchardfield',
                'variance_amt' => 3593.00,
                'renewal_on' => '2026-12-18'
            ]
        );
        SalonBudgetRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Budget record 3 · Noor Rahman Orchardfield · Orchardfield'],
            [
                'service_name' => 'Salon Budget record 3 · Noor Rahman Orchardfield · Orchardfield',
                'stylist_name' => 'Noor Rahman Orchardfield',
                'service_price' => 3617.00,
                'budget_name' => 'Noor Rahman Orchardfield',
                'variance_amt' => 3617.00,
                'renewal_on' => '2026-12-19'
            ]
        );
        SalonBudgetRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Budget record 4 · Farid Khan Orchardfield · Orchardfield'],
            [
                'service_name' => 'Salon Budget record 4 · Farid Khan Orchardfield · Orchardfield',
                'stylist_name' => 'Farid Khan Orchardfield',
                'service_price' => 3641.00,
                'budget_name' => 'Farid Khan Orchardfield',
                'variance_amt' => 3641.00,
                'renewal_on' => '2026-12-20'
            ]
        );
        SalonBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Salon Budget party 1 · Hana Rahman Orchardfield · Orchardfield'],
            [
                'account_name' => 'Salon Budget party 1 · Hana Rahman Orchardfield · Orchardfield',
                'contact_name' => 'Hana Rahman Orchardfield',
                'owner_name' => 'Hana Rahman Orchardfield',
                'balance_due' => 3580.00,
                'external_ref' => 'Dhaka External reference 1',
                'renewal_on' => '2026-12-17'
            ]
        );
        SalonBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Salon Budget party 2 · Imran Khan Orchardfield · Orchardfield'],
            [
                'account_name' => 'Salon Budget party 2 · Imran Khan Orchardfield · Orchardfield',
                'contact_name' => 'Imran Khan Orchardfield',
                'owner_name' => 'Imran Khan Orchardfield',
                'balance_due' => 3604.00,
                'external_ref' => 'Dhaka External reference 2',
                'renewal_on' => '2026-12-18'
            ]
        );
        SalonBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Salon Budget party 3 · Sadia Rahman Orchardfield · Orchardfield'],
            [
                'account_name' => 'Salon Budget party 3 · Sadia Rahman Orchardfield · Orchardfield',
                'contact_name' => 'Sadia Rahman Orchardfield',
                'owner_name' => 'Sadia Rahman Orchardfield',
                'balance_due' => 3628.00,
                'external_ref' => 'Dhaka External reference 3',
                'renewal_on' => '2026-12-19'
            ]
        );
        SalonBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Salon Budget party 4 · Rahim Khan Orchardfield · Orchardfield'],
            [
                'account_name' => 'Salon Budget party 4 · Rahim Khan Orchardfield · Orchardfield',
                'contact_name' => 'Rahim Khan Orchardfield',
                'owner_name' => 'Rahim Khan Orchardfield',
                'balance_due' => 3652.00,
                'external_ref' => 'Dhaka External reference 4',
                'renewal_on' => '2026-12-20'
            ]
        );
        SalonBudgetCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Budget cash 1 · Lamia Rahman Orchardfield · Orchardfield'],
            [
                'payer_name' => 'Salon Budget cash 1 · Lamia Rahman Orchardfield · Orchardfield',
                'due_on' => '2026-12-17',
                'tax_amount' => 3591.00,
                'chase_on' => '2026-12-17',
                'receipt_sent' => true,
                'late_fee' => 3591.00
            ]
        );
        SalonBudgetCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Budget cash 2 · Kabir Khan Orchardfield · Orchardfield'],
            [
                'payer_name' => 'Salon Budget cash 2 · Kabir Khan Orchardfield · Orchardfield',
                'due_on' => '2026-12-18',
                'tax_amount' => 3615.00,
                'chase_on' => '2026-12-18',
                'receipt_sent' => false,
                'late_fee' => 3615.00
            ]
        );
        SalonBudgetCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Budget cash 3 · Nusrat Rahman Orchardfield · Orchardfield'],
            [
                'payer_name' => 'Salon Budget cash 3 · Nusrat Rahman Orchardfield · Orchardfield',
                'due_on' => '2026-12-19',
                'tax_amount' => 3639.00,
                'chase_on' => '2026-12-19',
                'receipt_sent' => true,
                'late_fee' => 3639.00
            ]
        );
        SalonBudgetCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Budget cash 4 · Tariq Khan Orchardfield · Orchardfield'],
            [
                'payer_name' => 'Salon Budget cash 4 · Tariq Khan Orchardfield · Orchardfield',
                'due_on' => '2026-12-20',
                'tax_amount' => 3663.00,
                'chase_on' => '2026-12-20',
                'receipt_sent' => false,
                'late_fee' => 3663.00
            ]
        );
        SalonBudgetCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Budget crew 1 · Amina Rahman Orchardfield · Orchardfield'],
            [
                'role_title' => 'Salon Budget crew 1 · Amina Rahman Orchardfield · Orchardfield',
                'hourly_rate' => 3602.00,
                'active_crew' => true,
                'skill_name' => 'Amina Rahman Orchardfield',
                'overtime_ok' => true,
                'emergency_name' => 'Amina Rahman Orchardfield'
            ]
        );
        SalonBudgetCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Budget crew 2 · Yusuf Khan Orchardfield · Orchardfield'],
            [
                'role_title' => 'Salon Budget crew 2 · Yusuf Khan Orchardfield · Orchardfield',
                'hourly_rate' => 3626.00,
                'active_crew' => false,
                'skill_name' => 'Yusuf Khan Orchardfield',
                'overtime_ok' => false,
                'emergency_name' => 'Yusuf Khan Orchardfield'
            ]
        );
        SalonBudgetCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Budget crew 3 · Noor Rahman Orchardfield · Orchardfield'],
            [
                'role_title' => 'Salon Budget crew 3 · Noor Rahman Orchardfield · Orchardfield',
                'hourly_rate' => 3650.00,
                'active_crew' => true,
                'skill_name' => 'Noor Rahman Orchardfield',
                'overtime_ok' => true,
                'emergency_name' => 'Noor Rahman Orchardfield'
            ]
        );
        SalonBudgetCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Budget crew 4 · Farid Khan Orchardfield · Orchardfield'],
            [
                'role_title' => 'Salon Budget crew 4 · Farid Khan Orchardfield · Orchardfield',
                'hourly_rate' => 3674.00,
                'active_crew' => false,
                'skill_name' => 'Farid Khan Orchardfield',
                'overtime_ok' => false,
                'emergency_name' => 'Farid Khan Orchardfield'
            ]
        );
        SalonBudgetSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Budget supply 1 · Hana Rahman Orchardfield · Orchardfield'],
            [
                'item_name' => 'Salon Budget supply 1 · Hana Rahman Orchardfield · Orchardfield',
                'last_cost' => 3613.00,
                'lead_days' => 63,
                'next_delivery' => '2026-12-17',
                'supply_note' => 'Salon Budget supply 1 · Hana Rahman Orchardfield · Orchardfield is a salon and wellness row for Orchardfield in Dhaka, Bangladesh. The amount on this row is 3613.00 BDT. It belongs on the Suppliers · Salon Budget book and is not reused by another application.',
                'tax_number' => 'Dhaka Tax number 1'
            ]
        );
        SalonBudgetSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Budget supply 2 · Imran Khan Orchardfield · Orchardfield'],
            [
                'item_name' => 'Salon Budget supply 2 · Imran Khan Orchardfield · Orchardfield',
                'last_cost' => 3637.00,
                'lead_days' => 68,
                'next_delivery' => '2026-12-18',
                'supply_note' => 'Salon Budget supply 2 · Imran Khan Orchardfield · Orchardfield is a salon and wellness row for Orchardfield in Dhaka, Bangladesh. The amount on this row is 3637.00 BDT. It belongs on the Suppliers · Salon Budget book and is not reused by another application.',
                'tax_number' => 'Dhaka Tax number 2'
            ]
        );
        SalonBudgetSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Budget supply 3 · Sadia Rahman Orchardfield · Orchardfield'],
            [
                'item_name' => 'Salon Budget supply 3 · Sadia Rahman Orchardfield · Orchardfield',
                'last_cost' => 3661.00,
                'lead_days' => 73,
                'next_delivery' => '2026-12-19',
                'supply_note' => 'Salon Budget supply 3 · Sadia Rahman Orchardfield · Orchardfield is a salon and wellness row for Orchardfield in Dhaka, Bangladesh. The amount on this row is 3661.00 BDT. It belongs on the Suppliers · Salon Budget book and is not reused by another application.',
                'tax_number' => 'Dhaka Tax number 3'
            ]
        );
        SalonBudgetSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Budget supply 4 · Rahim Khan Orchardfield · Orchardfield'],
            [
                'item_name' => 'Salon Budget supply 4 · Rahim Khan Orchardfield · Orchardfield',
                'last_cost' => 3685.00,
                'lead_days' => 78,
                'next_delivery' => '2026-12-20',
                'supply_note' => 'Salon Budget supply 4 · Rahim Khan Orchardfield · Orchardfield is a salon and wellness row for Orchardfield in Dhaka, Bangladesh. The amount on this row is 3685.00 BDT. It belongs on the Suppliers · Salon Budget book and is not reused by another application.',
                'tax_number' => 'Dhaka Tax number 4'
            ]
        );
        SalonBudgetDiary::query()->updateOrCreate(
            ['location_name' => 'Salon Budget diary 1 · Lamia Rahman Orchardfield · Orchardfield'],
            [
                'location_name' => 'Salon Budget diary 1 · Lamia Rahman Orchardfield · Orchardfield',
                'closed_flag' => true,
                'severity' => 'info',
                'cost_impact' => 3624.00,
                'next_step' => 'Dhaka Next step 1',
                'happened_on' => '2026-12-17'
            ]
        );
        SalonBudgetDiary::query()->updateOrCreate(
            ['location_name' => 'Salon Budget diary 2 · Kabir Khan Orchardfield · Orchardfield'],
            [
                'location_name' => 'Salon Budget diary 2 · Kabir Khan Orchardfield · Orchardfield',
                'closed_flag' => false,
                'severity' => 'watch',
                'cost_impact' => 3648.00,
                'next_step' => 'Dhaka Next step 2',
                'happened_on' => '2026-12-18'
            ]
        );
        SalonBudgetDiary::query()->updateOrCreate(
            ['location_name' => 'Salon Budget diary 3 · Nusrat Rahman Orchardfield · Orchardfield'],
            [
                'location_name' => 'Salon Budget diary 3 · Nusrat Rahman Orchardfield · Orchardfield',
                'closed_flag' => true,
                'severity' => 'act',
                'cost_impact' => 3672.00,
                'next_step' => 'Dhaka Next step 3',
                'happened_on' => '2026-12-19'
            ]
        );
        SalonBudgetDiary::query()->updateOrCreate(
            ['location_name' => 'Salon Budget diary 4 · Tariq Khan Orchardfield · Orchardfield'],
            [
                'location_name' => 'Salon Budget diary 4 · Tariq Khan Orchardfield · Orchardfield',
                'closed_flag' => false,
                'severity' => 'stop',
                'cost_impact' => 3696.00,
                'next_step' => 'Dhaka Next step 4',
                'happened_on' => '2026-12-20'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'salon-budget-open'],
            [
                'title' => 'How Orchardfield opens Salon Budget',
                'excerpt' => 'Orchardfield keeps Salon Budget on one screen so a salon and wellness team in Dhaka can see jobs, stock, and cash together.',
                'body' => 'Orchardfield in Dhaka runs Salon Budget from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'salon-budget-monday'],
            [
                'title' => 'Salon Budget Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Salon Budget, then Money · Orchardfield, then Diary · Orchardfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
