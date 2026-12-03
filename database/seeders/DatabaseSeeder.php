<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BarcodeManufacturingRecord;
use App\Models\BarcodeManufacturingParty;
use App\Models\BarcodeManufacturingCash;
use App\Models\BarcodeManufacturingCrew;
use App\Models\BarcodeManufacturingSupply;
use App\Models\BarcodeManufacturingDiary;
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
                'name' => 'Goldenhouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8100000173',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@barcode-manufacturing.test'],
            [
                'name' => 'Hana Park Goldenhouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+81000001731',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@barcode-manufacturing.test'],
            [
                'name' => 'Kenji Kim Goldenhouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+81000001732',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Goldenhouse',
            'legal_name' => 'Goldenhouse Barcode Manufacturing',
            'tagline' => 'Barcode Manufacturing in Osaka',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Japan',
            'city' => 'Osaka',
            'currency' => 'JPY',
            'address' => '273 Midosuji, Osaka, Japan',
            'timezone' => 'Asia/Tokyo',
            'locale' => 'ja_JP',
            'company_phone' => '+8100000173',
            'company_email' => 'hello@barcode-manufacturing.test',
            'whatsapp' => '8100000173',
            'service_area' => 'Osaka, Japan',
            'tax_name' => 'Consumption tax',
            'tax_rate' => '10',
            'invoice_prefix' => 'GOLD-0173',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BarcodeManufacturingRecord::query()->updateOrCreate(
            ['barcode_value' => 'Barcode Manufacturing record 1 · Hana Park Goldenhouse · Goldenhouse'],
            [
                'barcode_value' => 'Barcode Manufacturing record 1 · Hana Park Goldenhouse · Goldenhouse',
                'symbology' => 'ean13',
                'label_count' => 85,
                'machine_code' => 'Osaka Machine 1',
                'unit_cost' => 3327.00,
                'sequence_no' => 85
            ]
        );
        BarcodeManufacturingRecord::query()->updateOrCreate(
            ['barcode_value' => 'Barcode Manufacturing record 2 · Kenji Kim Goldenhouse · Goldenhouse'],
            [
                'barcode_value' => 'Barcode Manufacturing record 2 · Kenji Kim Goldenhouse · Goldenhouse',
                'symbology' => 'code128',
                'label_count' => 90,
                'machine_code' => 'Osaka Machine 2',
                'unit_cost' => 3351.00,
                'sequence_no' => 90
            ]
        );
        BarcodeManufacturingRecord::query()->updateOrCreate(
            ['barcode_value' => 'Barcode Manufacturing record 3 · Mei Park Goldenhouse · Goldenhouse'],
            [
                'barcode_value' => 'Barcode Manufacturing record 3 · Mei Park Goldenhouse · Goldenhouse',
                'symbology' => 'qr',
                'label_count' => 5,
                'machine_code' => 'Osaka Machine 3',
                'unit_cost' => 3375.00,
                'sequence_no' => 5
            ]
        );
        BarcodeManufacturingRecord::query()->updateOrCreate(
            ['barcode_value' => 'Barcode Manufacturing record 4 · Sora Kim Goldenhouse · Goldenhouse'],
            [
                'barcode_value' => 'Barcode Manufacturing record 4 · Sora Kim Goldenhouse · Goldenhouse',
                'symbology' => 'upc',
                'label_count' => 10,
                'machine_code' => 'Osaka Machine 4',
                'unit_cost' => 3399.00,
                'sequence_no' => 10
            ]
        );
        BarcodeManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Barcode Manufacturing party 1 · Minh Park Goldenhouse · Goldenhouse'],
            [
                'account_name' => 'Barcode Manufacturing party 1 · Minh Park Goldenhouse · Goldenhouse',
                'contact_name' => 'Minh Park Goldenhouse',
                'city_name' => 'Minh Park Goldenhouse',
                'account_note' => 'Barcode Manufacturing party 1 · Minh Park Goldenhouse · Goldenhouse is a manufacturing row for Goldenhouse in Osaka, Japan. The amount on this row is 3338.00 JPY. It belongs on the Accounts · Barcode Manufacturing book and is not reused by another application.',
                'due_on' => '2026-12-12',
                'window_end' => '2026-12-12 08:15:00'
            ]
        );
        BarcodeManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Barcode Manufacturing party 2 · Aya Kim Goldenhouse · Goldenhouse'],
            [
                'account_name' => 'Barcode Manufacturing party 2 · Aya Kim Goldenhouse · Goldenhouse',
                'contact_name' => 'Aya Kim Goldenhouse',
                'city_name' => 'Aya Kim Goldenhouse',
                'account_note' => 'Barcode Manufacturing party 2 · Aya Kim Goldenhouse · Goldenhouse is a manufacturing row for Goldenhouse in Osaka, Japan. The amount on this row is 3362.00 JPY. It belongs on the Accounts · Barcode Manufacturing book and is not reused by another application.',
                'due_on' => '2026-12-13',
                'window_end' => '2026-12-13 09:15:00'
            ]
        );
        BarcodeManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Barcode Manufacturing party 3 · Wei Park Goldenhouse · Goldenhouse'],
            [
                'account_name' => 'Barcode Manufacturing party 3 · Wei Park Goldenhouse · Goldenhouse',
                'contact_name' => 'Wei Park Goldenhouse',
                'city_name' => 'Wei Park Goldenhouse',
                'account_note' => 'Barcode Manufacturing party 3 · Wei Park Goldenhouse · Goldenhouse is a manufacturing row for Goldenhouse in Osaka, Japan. The amount on this row is 3386.00 JPY. It belongs on the Accounts · Barcode Manufacturing book and is not reused by another application.',
                'due_on' => '2026-12-14',
                'window_end' => '2026-12-14 10:15:00'
            ]
        );
        BarcodeManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Barcode Manufacturing party 4 · Haruto Kim Goldenhouse · Goldenhouse'],
            [
                'account_name' => 'Barcode Manufacturing party 4 · Haruto Kim Goldenhouse · Goldenhouse',
                'contact_name' => 'Haruto Kim Goldenhouse',
                'city_name' => 'Haruto Kim Goldenhouse',
                'account_note' => 'Barcode Manufacturing party 4 · Haruto Kim Goldenhouse · Goldenhouse is a manufacturing row for Goldenhouse in Osaka, Japan. The amount on this row is 3410.00 JPY. It belongs on the Accounts · Barcode Manufacturing book and is not reused by another application.',
                'due_on' => '2026-12-15',
                'window_end' => '2026-12-15 11:15:00'
            ]
        );
        BarcodeManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Barcode Manufacturing cash 1 · Linh Park Goldenhouse · Goldenhouse'],
            [
                'payer_name' => 'Barcode Manufacturing cash 1 · Linh Park Goldenhouse · Goldenhouse',
                'issued_on' => '2026-12-12',
                'due_on' => '2026-12-12',
                'money_state' => 'draft',
                'late_fee' => 3349.00,
                'money_note' => 'Barcode Manufacturing cash 1 · Linh Park Goldenhouse · Goldenhouse is a manufacturing row for Goldenhouse in Osaka, Japan. The amount on this row is 3349.00 JPY. It belongs on the Money · Goldenhouse book and is not reused by another application.'
            ]
        );
        BarcodeManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Barcode Manufacturing cash 2 · Jiwoo Kim Goldenhouse · Goldenhouse'],
            [
                'payer_name' => 'Barcode Manufacturing cash 2 · Jiwoo Kim Goldenhouse · Goldenhouse',
                'issued_on' => '2026-12-13',
                'due_on' => '2026-12-13',
                'money_state' => 'sent',
                'late_fee' => 3373.00,
                'money_note' => 'Barcode Manufacturing cash 2 · Jiwoo Kim Goldenhouse · Goldenhouse is a manufacturing row for Goldenhouse in Osaka, Japan. The amount on this row is 3373.00 JPY. It belongs on the Money · Goldenhouse book and is not reused by another application.'
            ]
        );
        BarcodeManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Barcode Manufacturing cash 3 · An Park Goldenhouse · Goldenhouse'],
            [
                'payer_name' => 'Barcode Manufacturing cash 3 · An Park Goldenhouse · Goldenhouse',
                'issued_on' => '2026-12-14',
                'due_on' => '2026-12-14',
                'money_state' => 'partial',
                'late_fee' => 3397.00,
                'money_note' => 'Barcode Manufacturing cash 3 · An Park Goldenhouse · Goldenhouse is a manufacturing row for Goldenhouse in Osaka, Japan. The amount on this row is 3397.00 JPY. It belongs on the Money · Goldenhouse book and is not reused by another application.'
            ]
        );
        BarcodeManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Barcode Manufacturing cash 4 · Riku Kim Goldenhouse · Goldenhouse'],
            [
                'payer_name' => 'Barcode Manufacturing cash 4 · Riku Kim Goldenhouse · Goldenhouse',
                'issued_on' => '2026-12-15',
                'due_on' => '2026-12-15',
                'money_state' => 'paid',
                'late_fee' => 3421.00,
                'money_note' => 'Barcode Manufacturing cash 4 · Riku Kim Goldenhouse · Goldenhouse is a manufacturing row for Goldenhouse in Osaka, Japan. The amount on this row is 3421.00 JPY. It belongs on the Money · Goldenhouse book and is not reused by another application.'
            ]
        );
        BarcodeManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Barcode Manufacturing crew 1 · Hana Park Goldenhouse · Goldenhouse'],
            [
                'role_title' => 'Barcode Manufacturing crew 1 · Hana Park Goldenhouse · Goldenhouse',
                'shift_name' => 'open',
                'phone_no' => 'Osaka Phone 1',
                'active_crew' => true,
                'review_on' => '2026-12-12',
                'overtime_ok' => true
            ]
        );
        BarcodeManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Barcode Manufacturing crew 2 · Kenji Kim Goldenhouse · Goldenhouse'],
            [
                'role_title' => 'Barcode Manufacturing crew 2 · Kenji Kim Goldenhouse · Goldenhouse',
                'shift_name' => 'mid',
                'phone_no' => 'Osaka Phone 2',
                'active_crew' => false,
                'review_on' => '2026-12-13',
                'overtime_ok' => false
            ]
        );
        BarcodeManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Barcode Manufacturing crew 3 · Mei Park Goldenhouse · Goldenhouse'],
            [
                'role_title' => 'Barcode Manufacturing crew 3 · Mei Park Goldenhouse · Goldenhouse',
                'shift_name' => 'close',
                'phone_no' => 'Osaka Phone 3',
                'active_crew' => true,
                'review_on' => '2026-12-14',
                'overtime_ok' => true
            ]
        );
        BarcodeManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Barcode Manufacturing crew 4 · Sora Kim Goldenhouse · Goldenhouse'],
            [
                'role_title' => 'Barcode Manufacturing crew 4 · Sora Kim Goldenhouse · Goldenhouse',
                'shift_name' => 'night',
                'phone_no' => 'Osaka Phone 4',
                'active_crew' => false,
                'review_on' => '2026-12-15',
                'overtime_ok' => false
            ]
        );
        BarcodeManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Barcode Manufacturing supply 1 · Minh Park Goldenhouse · Goldenhouse'],
            [
                'item_name' => 'Barcode Manufacturing supply 1 · Minh Park Goldenhouse · Goldenhouse',
                'sku_code' => 'Osaka Supplier SKU 1',
                'lead_days' => 85,
                'preferred' => true,
                'warehouse_name' => 'Minh Park Goldenhouse',
                'currency_code' => 'Osaka Currency 1'
            ]
        );
        BarcodeManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Barcode Manufacturing supply 2 · Aya Kim Goldenhouse · Goldenhouse'],
            [
                'item_name' => 'Barcode Manufacturing supply 2 · Aya Kim Goldenhouse · Goldenhouse',
                'sku_code' => 'Osaka Supplier SKU 2',
                'lead_days' => 90,
                'preferred' => false,
                'warehouse_name' => 'Aya Kim Goldenhouse',
                'currency_code' => 'Osaka Currency 2'
            ]
        );
        BarcodeManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Barcode Manufacturing supply 3 · Wei Park Goldenhouse · Goldenhouse'],
            [
                'item_name' => 'Barcode Manufacturing supply 3 · Wei Park Goldenhouse · Goldenhouse',
                'sku_code' => 'Osaka Supplier SKU 3',
                'lead_days' => 5,
                'preferred' => true,
                'warehouse_name' => 'Wei Park Goldenhouse',
                'currency_code' => 'Osaka Currency 3'
            ]
        );
        BarcodeManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Barcode Manufacturing supply 4 · Haruto Kim Goldenhouse · Goldenhouse'],
            [
                'item_name' => 'Barcode Manufacturing supply 4 · Haruto Kim Goldenhouse · Goldenhouse',
                'sku_code' => 'Osaka Supplier SKU 4',
                'lead_days' => 10,
                'preferred' => false,
                'warehouse_name' => 'Haruto Kim Goldenhouse',
                'currency_code' => 'Osaka Currency 4'
            ]
        );
        BarcodeManufacturingDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Barcode Manufacturing diary 1 · Linh Park Goldenhouse · Goldenhouse'],
            [
                'attachment_ref' => 'Barcode Manufacturing diary 1 · Linh Park Goldenhouse · Goldenhouse',
                'public_flag' => true,
                'next_step' => 'Osaka Next step 1',
                'happened_on' => '2026-12-12',
                'happened_at' => '2026-12-12 08:15:00',
                'closed_flag' => true
            ]
        );
        BarcodeManufacturingDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Barcode Manufacturing diary 2 · Jiwoo Kim Goldenhouse · Goldenhouse'],
            [
                'attachment_ref' => 'Barcode Manufacturing diary 2 · Jiwoo Kim Goldenhouse · Goldenhouse',
                'public_flag' => false,
                'next_step' => 'Osaka Next step 2',
                'happened_on' => '2026-12-13',
                'happened_at' => '2026-12-13 09:15:00',
                'closed_flag' => false
            ]
        );
        BarcodeManufacturingDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Barcode Manufacturing diary 3 · An Park Goldenhouse · Goldenhouse'],
            [
                'attachment_ref' => 'Barcode Manufacturing diary 3 · An Park Goldenhouse · Goldenhouse',
                'public_flag' => true,
                'next_step' => 'Osaka Next step 3',
                'happened_on' => '2026-12-14',
                'happened_at' => '2026-12-14 10:15:00',
                'closed_flag' => true
            ]
        );
        BarcodeManufacturingDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Barcode Manufacturing diary 4 · Riku Kim Goldenhouse · Goldenhouse'],
            [
                'attachment_ref' => 'Barcode Manufacturing diary 4 · Riku Kim Goldenhouse · Goldenhouse',
                'public_flag' => false,
                'next_step' => 'Osaka Next step 4',
                'happened_on' => '2026-12-15',
                'happened_at' => '2026-12-15 11:15:00',
                'closed_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'barcode-manufacturing-open'],
            [
                'title' => 'How Goldenhouse opens Barcode Manufacturing',
                'excerpt' => 'Open Goldenhouse when the plant in Osaka needs Barcode Manufacturing handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Goldenhouse in Osaka runs Barcode Manufacturing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'barcode-manufacturing-monday'],
            [
                'title' => 'Barcode Manufacturing Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Barcode Manufacturing, then Money · Goldenhouse, then Diary · Goldenhouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
