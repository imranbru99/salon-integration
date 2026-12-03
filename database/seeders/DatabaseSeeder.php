<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SalonIntegrationRecord;
use App\Models\SalonIntegrationParty;
use App\Models\SalonIntegrationCash;
use App\Models\SalonIntegrationCrew;
use App\Models\SalonIntegrationSupply;
use App\Models\SalonIntegrationDiary;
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
                'name' => 'Velvetloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9000000714',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@salon-integration.test'],
            [
                'name' => 'Omar Hassan Velvetloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+90000007141',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@salon-integration.test'],
            [
                'name' => 'Layla Aziz Velvetloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+90000007142',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Velvetloft',
            'legal_name' => 'Velvetloft Salon Integration',
            'tagline' => 'Salon Integration in Istanbul',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Turkey',
            'city' => 'Istanbul',
            'currency' => 'TRY',
            'address' => '814 Istiklal Caddesi, Istanbul, Turkey',
            'timezone' => 'Europe/Istanbul',
            'locale' => 'tr_TR',
            'company_phone' => '+9000000714',
            'company_email' => 'hello@salon-integration.test',
            'whatsapp' => '9000000714',
            'service_area' => 'Istanbul, Turkey',
            'tax_name' => 'KDV',
            'tax_rate' => '20',
            'invoice_prefix' => 'VELV-0714',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SalonIntegrationRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Integration record 1 · Omar Hassan Velvetloft · Velvetloft'],
            [
                'service_name' => 'Salon Integration record 1 · Omar Hassan Velvetloft · Velvetloft',
                'stylist_name' => 'Omar Hassan Velvetloft',
                'retail_added' => true,
                'due_on' => '2026-12-13',
                'tax_amount' => 4006.00,
                'renewal_on' => '2026-12-13'
            ]
        );
        SalonIntegrationRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Integration record 2 · Layla Aziz Velvetloft · Velvetloft'],
            [
                'service_name' => 'Salon Integration record 2 · Layla Aziz Velvetloft · Velvetloft',
                'stylist_name' => 'Layla Aziz Velvetloft',
                'retail_added' => false,
                'due_on' => '2026-12-14',
                'tax_amount' => 4030.00,
                'renewal_on' => '2026-12-14'
            ]
        );
        SalonIntegrationRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Integration record 3 · Hassan Hassan Velvetloft · Velvetloft'],
            [
                'service_name' => 'Salon Integration record 3 · Hassan Hassan Velvetloft · Velvetloft',
                'stylist_name' => 'Hassan Hassan Velvetloft',
                'retail_added' => true,
                'due_on' => '2026-12-15',
                'tax_amount' => 4054.00,
                'renewal_on' => '2026-12-15'
            ]
        );
        SalonIntegrationRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Integration record 4 · Yara Aziz Velvetloft · Velvetloft'],
            [
                'service_name' => 'Salon Integration record 4 · Yara Aziz Velvetloft · Velvetloft',
                'stylist_name' => 'Yara Aziz Velvetloft',
                'retail_added' => false,
                'due_on' => '2026-12-16',
                'tax_amount' => 4078.00,
                'renewal_on' => '2026-12-16'
            ]
        );
        SalonIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Salon Integration party 1 · Karim Hassan Velvetloft · Velvetloft'],
            [
                'account_name' => 'Salon Integration party 1 · Karim Hassan Velvetloft · Velvetloft',
                'contact_name' => 'Karim Hassan Velvetloft',
                'opened_on' => '2026-12-13',
                'location_name' => 'Karim Hassan Velvetloft',
                'window_end' => '2026-12-13 08:15:00',
                'condition_note' => 'Salon Integration party 1 · Karim Hassan Velvetloft · Velvetloft is a salon and wellness row for Velvetloft in Istanbul, Turkey. The amount on this row is 4017.00 TRY. It belongs on the Accounts · Salon Integration book and is not reused by another application.'
            ]
        );
        SalonIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Salon Integration party 2 · Hiba Aziz Velvetloft · Velvetloft'],
            [
                'account_name' => 'Salon Integration party 2 · Hiba Aziz Velvetloft · Velvetloft',
                'contact_name' => 'Hiba Aziz Velvetloft',
                'opened_on' => '2026-12-14',
                'location_name' => 'Hiba Aziz Velvetloft',
                'window_end' => '2026-12-14 09:15:00',
                'condition_note' => 'Salon Integration party 2 · Hiba Aziz Velvetloft · Velvetloft is a salon and wellness row for Velvetloft in Istanbul, Turkey. The amount on this row is 4041.00 TRY. It belongs on the Accounts · Salon Integration book and is not reused by another application.'
            ]
        );
        SalonIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Salon Integration party 3 · Samir Hassan Velvetloft · Velvetloft'],
            [
                'account_name' => 'Salon Integration party 3 · Samir Hassan Velvetloft · Velvetloft',
                'contact_name' => 'Samir Hassan Velvetloft',
                'opened_on' => '2026-12-15',
                'location_name' => 'Samir Hassan Velvetloft',
                'window_end' => '2026-12-15 10:15:00',
                'condition_note' => 'Salon Integration party 3 · Samir Hassan Velvetloft · Velvetloft is a salon and wellness row for Velvetloft in Istanbul, Turkey. The amount on this row is 4065.00 TRY. It belongs on the Accounts · Salon Integration book and is not reused by another application.'
            ]
        );
        SalonIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Salon Integration party 4 · Dina Aziz Velvetloft · Velvetloft'],
            [
                'account_name' => 'Salon Integration party 4 · Dina Aziz Velvetloft · Velvetloft',
                'contact_name' => 'Dina Aziz Velvetloft',
                'opened_on' => '2026-12-16',
                'location_name' => 'Dina Aziz Velvetloft',
                'window_end' => '2026-12-16 11:15:00',
                'condition_note' => 'Salon Integration party 4 · Dina Aziz Velvetloft · Velvetloft is a salon and wellness row for Velvetloft in Istanbul, Turkey. The amount on this row is 4089.00 TRY. It belongs on the Accounts · Salon Integration book and is not reused by another application.'
            ]
        );
        SalonIntegrationCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Integration cash 1 · Rashid Hassan Velvetloft · Velvetloft'],
            [
                'payer_name' => 'Salon Integration cash 1 · Rashid Hassan Velvetloft · Velvetloft',
                'net_amount' => 4028.00,
                'paid_amount' => 4028.00,
                'money_state' => 'draft',
                'receipt_sent' => true,
                'money_note' => 'Salon Integration cash 1 · Rashid Hassan Velvetloft · Velvetloft is a salon and wellness row for Velvetloft in Istanbul, Turkey. The amount on this row is 4028.00 TRY. It belongs on the Money · Velvetloft book and is not reused by another application.'
            ]
        );
        SalonIntegrationCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Integration cash 2 · Salma Aziz Velvetloft · Velvetloft'],
            [
                'payer_name' => 'Salon Integration cash 2 · Salma Aziz Velvetloft · Velvetloft',
                'net_amount' => 4052.00,
                'paid_amount' => 4052.00,
                'money_state' => 'sent',
                'receipt_sent' => false,
                'money_note' => 'Salon Integration cash 2 · Salma Aziz Velvetloft · Velvetloft is a salon and wellness row for Velvetloft in Istanbul, Turkey. The amount on this row is 4052.00 TRY. It belongs on the Money · Velvetloft book and is not reused by another application.'
            ]
        );
        SalonIntegrationCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Integration cash 3 · Farid Hassan Velvetloft · Velvetloft'],
            [
                'payer_name' => 'Salon Integration cash 3 · Farid Hassan Velvetloft · Velvetloft',
                'net_amount' => 4076.00,
                'paid_amount' => 4076.00,
                'money_state' => 'partial',
                'receipt_sent' => true,
                'money_note' => 'Salon Integration cash 3 · Farid Hassan Velvetloft · Velvetloft is a salon and wellness row for Velvetloft in Istanbul, Turkey. The amount on this row is 4076.00 TRY. It belongs on the Money · Velvetloft book and is not reused by another application.'
            ]
        );
        SalonIntegrationCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Integration cash 4 · Amira Aziz Velvetloft · Velvetloft'],
            [
                'payer_name' => 'Salon Integration cash 4 · Amira Aziz Velvetloft · Velvetloft',
                'net_amount' => 4100.00,
                'paid_amount' => 4100.00,
                'money_state' => 'paid',
                'receipt_sent' => false,
                'money_note' => 'Salon Integration cash 4 · Amira Aziz Velvetloft · Velvetloft is a salon and wellness row for Velvetloft in Istanbul, Turkey. The amount on this row is 4100.00 TRY. It belongs on the Money · Velvetloft book and is not reused by another application.'
            ]
        );
        SalonIntegrationCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Integration crew 1 · Omar Hassan Velvetloft · Velvetloft'],
            [
                'role_title' => 'Salon Integration crew 1 · Omar Hassan Velvetloft · Velvetloft',
                'phone_no' => 'Istanbul Phone 1',
                'station_name' => 'Omar Hassan Velvetloft',
                'badge_code' => 'Istanbul Badge 1',
                'emergency_name' => 'Omar Hassan Velvetloft',
                'language_name' => 'Omar Hassan Velvetloft'
            ]
        );
        SalonIntegrationCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Integration crew 2 · Layla Aziz Velvetloft · Velvetloft'],
            [
                'role_title' => 'Salon Integration crew 2 · Layla Aziz Velvetloft · Velvetloft',
                'phone_no' => 'Istanbul Phone 2',
                'station_name' => 'Layla Aziz Velvetloft',
                'badge_code' => 'Istanbul Badge 2',
                'emergency_name' => 'Layla Aziz Velvetloft',
                'language_name' => 'Layla Aziz Velvetloft'
            ]
        );
        SalonIntegrationCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Integration crew 3 · Hassan Hassan Velvetloft · Velvetloft'],
            [
                'role_title' => 'Salon Integration crew 3 · Hassan Hassan Velvetloft · Velvetloft',
                'phone_no' => 'Istanbul Phone 3',
                'station_name' => 'Hassan Hassan Velvetloft',
                'badge_code' => 'Istanbul Badge 3',
                'emergency_name' => 'Hassan Hassan Velvetloft',
                'language_name' => 'Hassan Hassan Velvetloft'
            ]
        );
        SalonIntegrationCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Integration crew 4 · Yara Aziz Velvetloft · Velvetloft'],
            [
                'role_title' => 'Salon Integration crew 4 · Yara Aziz Velvetloft · Velvetloft',
                'phone_no' => 'Istanbul Phone 4',
                'station_name' => 'Yara Aziz Velvetloft',
                'badge_code' => 'Istanbul Badge 4',
                'emergency_name' => 'Yara Aziz Velvetloft',
                'language_name' => 'Yara Aziz Velvetloft'
            ]
        );
        SalonIntegrationSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Integration supply 1 · Karim Hassan Velvetloft · Velvetloft'],
            [
                'item_name' => 'Salon Integration supply 1 · Karim Hassan Velvetloft · Velvetloft',
                'lead_days' => 86,
                'preferred' => true,
                'contact_name' => 'Karim Hassan Velvetloft',
                'contract_until' => '2026-12-13',
                'currency_code' => 'Istanbul Currency 1'
            ]
        );
        SalonIntegrationSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Integration supply 2 · Hiba Aziz Velvetloft · Velvetloft'],
            [
                'item_name' => 'Salon Integration supply 2 · Hiba Aziz Velvetloft · Velvetloft',
                'lead_days' => 91,
                'preferred' => false,
                'contact_name' => 'Hiba Aziz Velvetloft',
                'contract_until' => '2026-12-14',
                'currency_code' => 'Istanbul Currency 2'
            ]
        );
        SalonIntegrationSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Integration supply 3 · Samir Hassan Velvetloft · Velvetloft'],
            [
                'item_name' => 'Salon Integration supply 3 · Samir Hassan Velvetloft · Velvetloft',
                'lead_days' => 6,
                'preferred' => true,
                'contact_name' => 'Samir Hassan Velvetloft',
                'contract_until' => '2026-12-15',
                'currency_code' => 'Istanbul Currency 3'
            ]
        );
        SalonIntegrationSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Integration supply 4 · Dina Aziz Velvetloft · Velvetloft'],
            [
                'item_name' => 'Salon Integration supply 4 · Dina Aziz Velvetloft · Velvetloft',
                'lead_days' => 11,
                'preferred' => false,
                'contact_name' => 'Dina Aziz Velvetloft',
                'contract_until' => '2026-12-16',
                'currency_code' => 'Istanbul Currency 4'
            ]
        );
        SalonIntegrationDiary::query()->updateOrCreate(
            ['witness_name' => 'Salon Integration diary 1 · Rashid Hassan Velvetloft · Velvetloft'],
            [
                'witness_name' => 'Salon Integration diary 1 · Rashid Hassan Velvetloft · Velvetloft',
                'attachment_ref' => 'Istanbul File reference 1',
                'cost_impact' => 4061.00,
                'happened_on' => '2026-12-13',
                'closed_flag' => true,
                'entry_body' => 'Salon Integration diary 1 · Rashid Hassan Velvetloft · Velvetloft is a salon and wellness row for Velvetloft in Istanbul, Turkey. The amount on this row is 4061.00 TRY. It belongs on the Diary · Velvetloft book and is not reused by another application.'
            ]
        );
        SalonIntegrationDiary::query()->updateOrCreate(
            ['witness_name' => 'Salon Integration diary 2 · Salma Aziz Velvetloft · Velvetloft'],
            [
                'witness_name' => 'Salon Integration diary 2 · Salma Aziz Velvetloft · Velvetloft',
                'attachment_ref' => 'Istanbul File reference 2',
                'cost_impact' => 4085.00,
                'happened_on' => '2026-12-14',
                'closed_flag' => false,
                'entry_body' => 'Salon Integration diary 2 · Salma Aziz Velvetloft · Velvetloft is a salon and wellness row for Velvetloft in Istanbul, Turkey. The amount on this row is 4085.00 TRY. It belongs on the Diary · Velvetloft book and is not reused by another application.'
            ]
        );
        SalonIntegrationDiary::query()->updateOrCreate(
            ['witness_name' => 'Salon Integration diary 3 · Farid Hassan Velvetloft · Velvetloft'],
            [
                'witness_name' => 'Salon Integration diary 3 · Farid Hassan Velvetloft · Velvetloft',
                'attachment_ref' => 'Istanbul File reference 3',
                'cost_impact' => 4109.00,
                'happened_on' => '2026-12-15',
                'closed_flag' => true,
                'entry_body' => 'Salon Integration diary 3 · Farid Hassan Velvetloft · Velvetloft is a salon and wellness row for Velvetloft in Istanbul, Turkey. The amount on this row is 4109.00 TRY. It belongs on the Diary · Velvetloft book and is not reused by another application.'
            ]
        );
        SalonIntegrationDiary::query()->updateOrCreate(
            ['witness_name' => 'Salon Integration diary 4 · Amira Aziz Velvetloft · Velvetloft'],
            [
                'witness_name' => 'Salon Integration diary 4 · Amira Aziz Velvetloft · Velvetloft',
                'attachment_ref' => 'Istanbul File reference 4',
                'cost_impact' => 4133.00,
                'happened_on' => '2026-12-16',
                'closed_flag' => false,
                'entry_body' => 'Salon Integration diary 4 · Amira Aziz Velvetloft · Velvetloft is a salon and wellness row for Velvetloft in Istanbul, Turkey. The amount on this row is 4133.00 TRY. It belongs on the Diary · Velvetloft book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'salon-integration-open'],
            [
                'title' => 'How Velvetloft opens Salon Integration',
                'excerpt' => 'In Istanbul, Velvetloft runs Salon Integration as the daily book of the salon, from the first quote to the paid invoice.',
                'body' => 'Velvetloft in Istanbul runs Salon Integration from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'salon-integration-monday'],
            [
                'title' => 'Salon Integration Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Salon Integration, then Money · Velvetloft, then Diary · Velvetloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
