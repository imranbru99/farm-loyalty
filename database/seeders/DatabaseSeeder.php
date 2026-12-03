<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FarmLoyaltyRecord;
use App\Models\FarmLoyaltyParty;
use App\Models\FarmLoyaltyCash;
use App\Models\FarmLoyaltyCrew;
use App\Models\FarmLoyaltySupply;
use App\Models\FarmLoyaltyDiary;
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
                'name' => 'Quarrypost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8600000543',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@farm-loyalty.test'],
            [
                'name' => 'Hana Park Quarrypost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+86000005431',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@farm-loyalty.test'],
            [
                'name' => 'Kenji Kim Quarrypost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+86000005432',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quarrypost',
            'legal_name' => 'Quarrypost Farm Loyalty',
            'tagline' => 'Farm Loyalty in Shanghai',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'China',
            'city' => 'Shanghai',
            'currency' => 'CNY',
            'address' => '643 Nanjing Road, Shanghai, China',
            'timezone' => 'Asia/Shanghai',
            'locale' => 'zh_CN',
            'company_phone' => '+8600000543',
            'company_email' => 'hello@farm-loyalty.test',
            'whatsapp' => '8600000543',
            'service_area' => 'Shanghai, China',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'QUAR-0543',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FarmLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'Farm Loyalty record 1 · Hana Park Quarrypost · Quarrypost'],
            [
                'member_code' => 'Farm Loyalty record 1 · Hana Park Quarrypost · Quarrypost',
                'points_balance' => 5,
                'joined_on' => '2026-12-04',
                'field_note' => 'Farm Loyalty record 1 · Hana Park Quarrypost · Quarrypost is a agriculture row for Quarrypost in Shanghai, China. The amount on this row is 757.00 CNY. It belongs on the Farm Loyalty book and is not reused by another application.',
                'money_amount' => 757.00,
                'balance_due' => 757.00
            ]
        );
        FarmLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'Farm Loyalty record 2 · Kenji Kim Quarrypost · Quarrypost'],
            [
                'member_code' => 'Farm Loyalty record 2 · Kenji Kim Quarrypost · Quarrypost',
                'points_balance' => 10,
                'joined_on' => '2026-12-05',
                'field_note' => 'Farm Loyalty record 2 · Kenji Kim Quarrypost · Quarrypost is a agriculture row for Quarrypost in Shanghai, China. The amount on this row is 781.00 CNY. It belongs on the Farm Loyalty book and is not reused by another application.',
                'money_amount' => 781.00,
                'balance_due' => 781.00
            ]
        );
        FarmLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'Farm Loyalty record 3 · Mei Park Quarrypost · Quarrypost'],
            [
                'member_code' => 'Farm Loyalty record 3 · Mei Park Quarrypost · Quarrypost',
                'points_balance' => 15,
                'joined_on' => '2026-12-06',
                'field_note' => 'Farm Loyalty record 3 · Mei Park Quarrypost · Quarrypost is a agriculture row for Quarrypost in Shanghai, China. The amount on this row is 805.00 CNY. It belongs on the Farm Loyalty book and is not reused by another application.',
                'money_amount' => 805.00,
                'balance_due' => 805.00
            ]
        );
        FarmLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'Farm Loyalty record 4 · Sora Kim Quarrypost · Quarrypost'],
            [
                'member_code' => 'Farm Loyalty record 4 · Sora Kim Quarrypost · Quarrypost',
                'points_balance' => 20,
                'joined_on' => '2026-12-07',
                'field_note' => 'Farm Loyalty record 4 · Sora Kim Quarrypost · Quarrypost is a agriculture row for Quarrypost in Shanghai, China. The amount on this row is 829.00 CNY. It belongs on the Farm Loyalty book and is not reused by another application.',
                'money_amount' => 829.00,
                'balance_due' => 829.00
            ]
        );
        FarmLoyaltyParty::query()->updateOrCreate(
            ['account_name' => 'Farm Loyalty party 1 · Minh Park Quarrypost · Quarrypost'],
            [
                'account_name' => 'Farm Loyalty party 1 · Minh Park Quarrypost · Quarrypost',
                'contact_name' => 'Minh Park Quarrypost',
                'account_note' => 'Farm Loyalty party 1 · Minh Park Quarrypost · Quarrypost is a agriculture row for Quarrypost in Shanghai, China. The amount on this row is 768.00 CNY. It belongs on the Accounts · Farm Loyalty book and is not reused by another application.',
                'opened_on' => '2026-12-04',
                'location_name' => 'Minh Park Quarrypost',
                'source_name' => 'Minh Park Quarrypost'
            ]
        );
        FarmLoyaltyParty::query()->updateOrCreate(
            ['account_name' => 'Farm Loyalty party 2 · Aya Kim Quarrypost · Quarrypost'],
            [
                'account_name' => 'Farm Loyalty party 2 · Aya Kim Quarrypost · Quarrypost',
                'contact_name' => 'Aya Kim Quarrypost',
                'account_note' => 'Farm Loyalty party 2 · Aya Kim Quarrypost · Quarrypost is a agriculture row for Quarrypost in Shanghai, China. The amount on this row is 792.00 CNY. It belongs on the Accounts · Farm Loyalty book and is not reused by another application.',
                'opened_on' => '2026-12-05',
                'location_name' => 'Aya Kim Quarrypost',
                'source_name' => 'Aya Kim Quarrypost'
            ]
        );
        FarmLoyaltyParty::query()->updateOrCreate(
            ['account_name' => 'Farm Loyalty party 3 · Wei Park Quarrypost · Quarrypost'],
            [
                'account_name' => 'Farm Loyalty party 3 · Wei Park Quarrypost · Quarrypost',
                'contact_name' => 'Wei Park Quarrypost',
                'account_note' => 'Farm Loyalty party 3 · Wei Park Quarrypost · Quarrypost is a agriculture row for Quarrypost in Shanghai, China. The amount on this row is 816.00 CNY. It belongs on the Accounts · Farm Loyalty book and is not reused by another application.',
                'opened_on' => '2026-12-06',
                'location_name' => 'Wei Park Quarrypost',
                'source_name' => 'Wei Park Quarrypost'
            ]
        );
        FarmLoyaltyParty::query()->updateOrCreate(
            ['account_name' => 'Farm Loyalty party 4 · Haruto Kim Quarrypost · Quarrypost'],
            [
                'account_name' => 'Farm Loyalty party 4 · Haruto Kim Quarrypost · Quarrypost',
                'contact_name' => 'Haruto Kim Quarrypost',
                'account_note' => 'Farm Loyalty party 4 · Haruto Kim Quarrypost · Quarrypost is a agriculture row for Quarrypost in Shanghai, China. The amount on this row is 840.00 CNY. It belongs on the Accounts · Farm Loyalty book and is not reused by another application.',
                'opened_on' => '2026-12-07',
                'location_name' => 'Haruto Kim Quarrypost',
                'source_name' => 'Haruto Kim Quarrypost'
            ]
        );
        FarmLoyaltyCash::query()->updateOrCreate(
            ['money_title' => 'Farm Loyalty cash 1 · Linh Park Quarrypost · Quarrypost'],
            [
                'money_title' => 'Farm Loyalty cash 1 · Linh Park Quarrypost · Quarrypost',
                'issued_on' => '2026-12-04',
                'tax_amount' => 779.00,
                'money_state' => 'draft',
                'late_fee' => 779.00,
                'approved_flag' => true
            ]
        );
        FarmLoyaltyCash::query()->updateOrCreate(
            ['money_title' => 'Farm Loyalty cash 2 · Jiwoo Kim Quarrypost · Quarrypost'],
            [
                'money_title' => 'Farm Loyalty cash 2 · Jiwoo Kim Quarrypost · Quarrypost',
                'issued_on' => '2026-12-05',
                'tax_amount' => 803.00,
                'money_state' => 'sent',
                'late_fee' => 803.00,
                'approved_flag' => false
            ]
        );
        FarmLoyaltyCash::query()->updateOrCreate(
            ['money_title' => 'Farm Loyalty cash 3 · An Park Quarrypost · Quarrypost'],
            [
                'money_title' => 'Farm Loyalty cash 3 · An Park Quarrypost · Quarrypost',
                'issued_on' => '2026-12-06',
                'tax_amount' => 827.00,
                'money_state' => 'partial',
                'late_fee' => 827.00,
                'approved_flag' => true
            ]
        );
        FarmLoyaltyCash::query()->updateOrCreate(
            ['money_title' => 'Farm Loyalty cash 4 · Riku Kim Quarrypost · Quarrypost'],
            [
                'money_title' => 'Farm Loyalty cash 4 · Riku Kim Quarrypost · Quarrypost',
                'issued_on' => '2026-12-07',
                'tax_amount' => 851.00,
                'money_state' => 'paid',
                'late_fee' => 851.00,
                'approved_flag' => false
            ]
        );
        FarmLoyaltyCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Loyalty crew 1 · Hana Park Quarrypost · Quarrypost'],
            [
                'crew_name' => 'Farm Loyalty crew 1 · Hana Park Quarrypost · Quarrypost',
                'shift_name' => 'open',
                'active_crew' => true,
                'station_name' => 'Hana Park Quarrypost',
                'review_on' => '2026-12-04',
                'emergency_name' => 'Hana Park Quarrypost'
            ]
        );
        FarmLoyaltyCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Loyalty crew 2 · Kenji Kim Quarrypost · Quarrypost'],
            [
                'crew_name' => 'Farm Loyalty crew 2 · Kenji Kim Quarrypost · Quarrypost',
                'shift_name' => 'mid',
                'active_crew' => false,
                'station_name' => 'Kenji Kim Quarrypost',
                'review_on' => '2026-12-05',
                'emergency_name' => 'Kenji Kim Quarrypost'
            ]
        );
        FarmLoyaltyCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Loyalty crew 3 · Mei Park Quarrypost · Quarrypost'],
            [
                'crew_name' => 'Farm Loyalty crew 3 · Mei Park Quarrypost · Quarrypost',
                'shift_name' => 'close',
                'active_crew' => true,
                'station_name' => 'Mei Park Quarrypost',
                'review_on' => '2026-12-06',
                'emergency_name' => 'Mei Park Quarrypost'
            ]
        );
        FarmLoyaltyCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Loyalty crew 4 · Sora Kim Quarrypost · Quarrypost'],
            [
                'crew_name' => 'Farm Loyalty crew 4 · Sora Kim Quarrypost · Quarrypost',
                'shift_name' => 'night',
                'active_crew' => false,
                'station_name' => 'Sora Kim Quarrypost',
                'review_on' => '2026-12-07',
                'emergency_name' => 'Sora Kim Quarrypost'
            ]
        );
        FarmLoyaltySupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Loyalty supply 1 · Minh Park Quarrypost · Quarrypost'],
            [
                'supplier_name' => 'Farm Loyalty supply 1 · Minh Park Quarrypost · Quarrypost',
                'pack_qty' => 5,
                'last_cost' => 801.00,
                'lead_days' => 5,
                'preferred' => true,
                'supply_note' => 'Farm Loyalty supply 1 · Minh Park Quarrypost · Quarrypost is a agriculture row for Quarrypost in Shanghai, China. The amount on this row is 801.00 CNY. It belongs on the Suppliers · Farm Loyalty book and is not reused by another application.'
            ]
        );
        FarmLoyaltySupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Loyalty supply 2 · Aya Kim Quarrypost · Quarrypost'],
            [
                'supplier_name' => 'Farm Loyalty supply 2 · Aya Kim Quarrypost · Quarrypost',
                'pack_qty' => 10,
                'last_cost' => 825.00,
                'lead_days' => 10,
                'preferred' => false,
                'supply_note' => 'Farm Loyalty supply 2 · Aya Kim Quarrypost · Quarrypost is a agriculture row for Quarrypost in Shanghai, China. The amount on this row is 825.00 CNY. It belongs on the Suppliers · Farm Loyalty book and is not reused by another application.'
            ]
        );
        FarmLoyaltySupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Loyalty supply 3 · Wei Park Quarrypost · Quarrypost'],
            [
                'supplier_name' => 'Farm Loyalty supply 3 · Wei Park Quarrypost · Quarrypost',
                'pack_qty' => 15,
                'last_cost' => 849.00,
                'lead_days' => 15,
                'preferred' => true,
                'supply_note' => 'Farm Loyalty supply 3 · Wei Park Quarrypost · Quarrypost is a agriculture row for Quarrypost in Shanghai, China. The amount on this row is 849.00 CNY. It belongs on the Suppliers · Farm Loyalty book and is not reused by another application.'
            ]
        );
        FarmLoyaltySupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Loyalty supply 4 · Haruto Kim Quarrypost · Quarrypost'],
            [
                'supplier_name' => 'Farm Loyalty supply 4 · Haruto Kim Quarrypost · Quarrypost',
                'pack_qty' => 20,
                'last_cost' => 873.00,
                'lead_days' => 20,
                'preferred' => false,
                'supply_note' => 'Farm Loyalty supply 4 · Haruto Kim Quarrypost · Quarrypost is a agriculture row for Quarrypost in Shanghai, China. The amount on this row is 873.00 CNY. It belongs on the Suppliers · Farm Loyalty book and is not reused by another application.'
            ]
        );
        FarmLoyaltyDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Loyalty diary 1 · Linh Park Quarrypost · Quarrypost'],
            [
                'entry_title' => 'Farm Loyalty diary 1 · Linh Park Quarrypost · Quarrypost',
                'owner_name' => 'Linh Park Quarrypost',
                'location_name' => 'Linh Park Quarrypost',
                'attachment_ref' => 'Shanghai File reference 1',
                'minutes_spent' => 5,
                'cost_impact' => 812.00
            ]
        );
        FarmLoyaltyDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Loyalty diary 2 · Jiwoo Kim Quarrypost · Quarrypost'],
            [
                'entry_title' => 'Farm Loyalty diary 2 · Jiwoo Kim Quarrypost · Quarrypost',
                'owner_name' => 'Jiwoo Kim Quarrypost',
                'location_name' => 'Jiwoo Kim Quarrypost',
                'attachment_ref' => 'Shanghai File reference 2',
                'minutes_spent' => 10,
                'cost_impact' => 836.00
            ]
        );
        FarmLoyaltyDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Loyalty diary 3 · An Park Quarrypost · Quarrypost'],
            [
                'entry_title' => 'Farm Loyalty diary 3 · An Park Quarrypost · Quarrypost',
                'owner_name' => 'An Park Quarrypost',
                'location_name' => 'An Park Quarrypost',
                'attachment_ref' => 'Shanghai File reference 3',
                'minutes_spent' => 15,
                'cost_impact' => 860.00
            ]
        );
        FarmLoyaltyDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Loyalty diary 4 · Riku Kim Quarrypost · Quarrypost'],
            [
                'entry_title' => 'Farm Loyalty diary 4 · Riku Kim Quarrypost · Quarrypost',
                'owner_name' => 'Riku Kim Quarrypost',
                'location_name' => 'Riku Kim Quarrypost',
                'attachment_ref' => 'Shanghai File reference 4',
                'minutes_spent' => 20,
                'cost_impact' => 884.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'farm-loyalty-open'],
            [
                'title' => 'How Quarrypost opens Farm Loyalty',
                'excerpt' => 'Quarrypost\'s Farm Loyalty is the agriculture record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Quarrypost in Shanghai runs Farm Loyalty from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'farm-loyalty-monday'],
            [
                'title' => 'Farm Loyalty Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Farm Loyalty, then Money · Quarrypost, then Diary · Quarrypost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
