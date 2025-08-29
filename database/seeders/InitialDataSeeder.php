<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إدخال العملات الأساسية
        DB::table('currencies')->insert([
            ['CurrencyCode' => 'USD', 'CurrencyName' => 'US Dollar', 'IsDefault' => true],
            ['CurrencyCode' => 'EUR', 'CurrencyName' => 'Euro', 'IsDefault' => false],
            ['CurrencyCode' => 'SAR', 'CurrencyName' => 'Saudi Riyal', 'IsDefault' => false],
            ['CurrencyCode' => 'AED', 'CurrencyName' => 'UAE Dirham', 'IsDefault' => false],
        ]);

        // إدخال مجموعة المدير
        DB::table('usergroups')->insert([
            'GroupName' => 'Administrator'
        ]);

        // إدخال مستخدم المدير
        DB::table('users')->insert([
            'FullName' => 'مدير النظام',
            'Username' => 'admin',
            'PasswordHash' => Hash::make('admin123'),
            'GroupID' => 1,
            'IsActive' => true
        ]);

        // إدخال الصلاحيات الأساسية
        $permissions = [
            ['PermissionName' => 'manage_users', 'Description' => 'إدارة المستخدمين'],
            ['PermissionName' => 'manage_accounts', 'Description' => 'إدارة الحسابات'],
            ['PermissionName' => 'manage_products', 'Description' => 'إدارة المنتجات'],
            ['PermissionName' => 'manage_transactions', 'Description' => 'إدارة المعاملات'],
            ['PermissionName' => 'manage_payments', 'Description' => 'إدارة المدفوعات'],
            ['PermissionName' => 'view_reports', 'Description' => 'عرض التقارير'],
            ['PermissionName' => 'manage_settings', 'Description' => 'إدارة الإعدادات'],
        ];
        DB::table('permissions')->insert($permissions);

        // ربط المدير بجميع الصلاحيات
        $groupPermissions = [];
        for ($i = 1; $i <= 7; $i++) {
            $groupPermissions[] = ['GroupID' => 1, 'PermissionID' => $i];
        }
        DB::table('grouppermissions')->insert($groupPermissions);

        // إدخال فئات المنتجات الأساسية
        DB::table('categories')->insert([
            ['CategoryName' => 'خواتم ذهب'],
            ['CategoryName' => 'أساور ذهب'],
            ['CategoryName' => 'قلائد ذهب'],
            ['CategoryName' => 'أقراط ذهب'],
            ['CategoryName' => 'مجوهرات فضة'],
            ['CategoryName' => 'ساعات'],
        ]);

        // إدخال حسابات أساسية
        $accounts = [
            ['AccountName' => 'صندوق رئيسي', 'AccountType' => 'Cashbox', 'Identifier' => 'CASH-01', 'IsActive' => true],
            ['AccountName' => 'بنك الراجحي', 'AccountType' => 'Bank', 'Identifier' => 'BANK-RAJ', 'IsActive' => true],
            ['AccountName' => 'عملاء عامين', 'AccountType' => 'Customer', 'Identifier' => 'CUST-GEN', 'IsActive' => true],
            ['AccountName' => 'موردين عامين', 'AccountType' => 'Supplier', 'Identifier' => 'SUPP-GEN', 'IsActive' => true],
        ];
        DB::table('accounts')->insert($accounts);

        // إدخال أرصدة أولية للحسابات
        $balances = [];
        for ($accountId = 1; $accountId <= 4; $accountId++) {
            for ($currencyId = 1; $currencyId <= 4; $currencyId++) {
                $balances[] = [
                    'AccountID' => $accountId,
                    'CurrencyID' => $currencyId,
                    'CurrentBalance' => 0.0000,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
        DB::table('account_balances')->insert($balances);

        // إدخال منتج تجريبي
        DB::table('products')->insert([
            'ProductCode' => 'RING-001',
            'ProductName' => 'خاتم ذهب كلاسيكي',
            'CategoryID' => 1,
            'GoldWeight' => 5.500,
            'Purity' => '21K',
            'StoneWeight' => 0.000,
            'LaborCost' => 150.00,
            'CurrencyID' => 1, // USD كعملة افتراضية
            'StockByWeight' => 5.500,
            'StockByUnit' => 1,
        ]);
    }
}
