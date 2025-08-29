<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. إنشاء جدول العملات
        Schema::create('currencies', function (Blueprint $table) {
            $table->bigIncrements('CurrencyID');
            $table->string('CurrencyCode', 5)->unique();
            $table->string('CurrencyName', 50);
            $table->boolean('IsDefault')->default(false);
        });

        // 2. إنشاء جدول مجموعات المستخدمين
        Schema::create('usergroups', function (Blueprint $table) {
            $table->bigIncrements('GroupID');
            $table->string('GroupName', 50)->unique();
        });

        // 3. إنشاء جدول المستخدمين
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('UserID');
            $table->string('FullName', 100);
            $table->string('Username', 50)->unique();
            $table->string('PasswordHash', 255);
            $table->unsignedBigInteger('GroupID');
            $table->boolean('IsActive')->default(true);
            
            $table->foreign('GroupID')->references('GroupID')->on('usergroups')->onDelete('cascade');
        });

        // 4. إنشاء جدول الصلاحيات
        Schema::create('permissions', function (Blueprint $table) {
            $table->bigIncrements('PermissionID');
            $table->string('PermissionName', 100)->unique();
            $table->string('Description', 255)->nullable();
        });

        // 5. إنشاء جدول ربط المجموعات بالصلاحيات
        Schema::create('grouppermissions', function (Blueprint $table) {
            $table->unsignedBigInteger('GroupID');
            $table->unsignedBigInteger('PermissionID');
            
            $table->primary(['GroupID', 'PermissionID']);
            $table->foreign('GroupID')->references('GroupID')->on('usergroups')->onDelete('cascade');
            $table->foreign('PermissionID')->references('PermissionID')->on('permissions')->onDelete('cascade');
        });

        // 6. إنشاء جدول الحسابات
        Schema::create('accounts', function (Blueprint $table) {
            $table->bigIncrements('AccountID');
            $table->string('AccountName', 100);
            $table->string('AccountType', 20);
            $table->string('Identifier', 50)->nullable();
            $table->boolean('IsActive')->default(true);
        });

        // 7. إنشاء جدول أرصدة الحسابات
        Schema::create('account_balances', function (Blueprint $table) {
            $table->unsignedBigInteger('AccountID');
            $table->unsignedBigInteger('CurrencyID');
            $table->decimal('CurrentBalance', 18, 4)->default(0.0000);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            
            $table->primary(['AccountID', 'CurrencyID']);
            $table->foreign('AccountID')->references('AccountID')->on('accounts')->onDelete('cascade');
            $table->foreign('CurrencyID')->references('CurrencyID')->on('currencies')->onDelete('cascade');
        });

        // 8. إنشاء جدول الفئات
        Schema::create('categories', function (Blueprint $table) {
            $table->bigIncrements('CategoryID');
            $table->string('CategoryName', 100)->unique();
        });

        // 9. إنشاء جدول المنتجات
        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('ProductID');
            $table->string('ProductCode', 50)->unique()->nullable();
            $table->string('ProductName', 255);
            $table->unsignedBigInteger('CategoryID');
            $table->decimal('GoldWeight', 10, 3)->default(0.000);
            $table->string('Purity', 10)->nullable();
            $table->decimal('StoneWeight', 10, 3)->default(0.000);
            $table->decimal('LaborCost', 12, 2)->default(0.00);
            $table->unsignedBigInteger('CurrencyID')->nullable(); // إضافة العملة للمنتج
            $table->decimal('StockByWeight', 12, 3)->default(0.000);
            $table->integer('StockByUnit')->default(0);
            
            $table->foreign('CategoryID')->references('CategoryID')->on('categories')->onDelete('cascade');
            $table->foreign('CurrencyID')->references('CurrencyID')->on('currencies')->onDelete('set null');
        });

        // 10. إنشاء جدول المعاملات
        Schema::create('transactions', function (Blueprint $table) {
            $table->bigIncrements('TransactionID');
            $table->string('TransactionNumber', 50)->unique();
            $table->string('TransactionType', 20);
            $table->unsignedBigInteger('AccountID');
            $table->datetime('TransactionDate')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->unsignedBigInteger('CurrencyID');
            $table->decimal('TotalAmount', 15, 2);
            $table->decimal('PaidAmount', 15, 2)->default(0.00);
            $table->string('Notes', 500)->nullable();
            $table->unsignedBigInteger('UserID');
            $table->unsignedBigInteger('OriginalTransactionID')->nullable();
            
            $table->foreign('AccountID')->references('AccountID')->on('accounts')->onDelete('cascade');
            $table->foreign('CurrencyID')->references('CurrencyID')->on('currencies')->onDelete('cascade');
            $table->foreign('UserID')->references('UserID')->on('users')->onDelete('cascade');
            $table->foreign('OriginalTransactionID')->references('TransactionID')->on('transactions')->onDelete('set null');
        });

        // 11. إنشاء جدول تفاصيل المعاملات
        Schema::create('transactiondetails', function (Blueprint $table) {
            $table->bigIncrements('DetailID');
            $table->unsignedBigInteger('TransactionID');
            $table->unsignedBigInteger('ProductID');
            $table->integer('Quantity');
            $table->decimal('Weight', 12, 3);
            $table->decimal('UnitPrice', 12, 2);
            $table->decimal('LineTotal', 15, 2);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            
            $table->foreign('TransactionID')->references('TransactionID')->on('transactions')->onDelete('cascade');
            $table->foreign('ProductID')->references('ProductID')->on('products')->onDelete('cascade');
        });

        // 12. إنشاء جدول المدفوعات
        Schema::create('payments', function (Blueprint $table) {
            $table->bigIncrements('PaymentID');
            $table->string('PaymentNumber', 20)->unique();
            $table->unsignedBigInteger('TransactionID')->nullable();
            $table->unsignedBigInteger('FromAccountID');
            $table->unsignedBigInteger('ToAccountID');
            $table->datetime('PaymentDate')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->decimal('Amount', 15, 2);
            $table->unsignedBigInteger('CurrencyID');
            $table->string('Description', 255)->nullable();
            $table->unsignedBigInteger('UserID');
            
            $table->foreign('TransactionID')->references('TransactionID')->on('transactions')->onDelete('set null');
            $table->foreign('FromAccountID')->references('AccountID')->on('accounts')->onDelete('cascade');
            $table->foreign('ToAccountID')->references('AccountID')->on('accounts')->onDelete('cascade');
            $table->foreign('CurrencyID')->references('CurrencyID')->on('currencies')->onDelete('cascade');
            $table->foreign('UserID')->references('UserID')->on('users')->onDelete('cascade');
        });

        // 13. إنشاء جدول سجل المخزون
        Schema::create('inventorylog', function (Blueprint $table) {
            $table->bigIncrements('LogID');
            $table->unsignedBigInteger('ProductID');
            $table->unsignedBigInteger('TransactionID')->nullable();
            $table->string('MovementType', 20);
            $table->decimal('WeightChange', 12, 3)->default(0.000);
            $table->integer('UnitChange')->default(0);
            $table->datetime('LogDate')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->unsignedBigInteger('UserID');
            
            $table->foreign('ProductID')->references('ProductID')->on('products')->onDelete('cascade');
            $table->foreign('TransactionID')->references('TransactionID')->on('transactions')->onDelete('set null');
            $table->foreign('UserID')->references('UserID')->on('users')->onDelete('cascade');
        });

        // 14. إنشاء جداول Laravel الأساسية
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });

        Schema::create('jobs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });

        // 15. إضافة فهارس لتحسين الأداء
        DB::statement('CREATE INDEX IF NOT EXISTS idx_accounts_type_active ON accounts (AccountType, IsActive)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_payments_date ON payments (PaymentDate)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_payments_from ON payments (FromAccountID)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_payments_to ON payments (ToAccountID)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_payments_currency ON payments (CurrencyID)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_transactions_date ON transactions (TransactionDate)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_transactions_account ON transactions (AccountID)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_transactions_account_type ON transactions (AccountID, TransactionType)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_products_category ON products (CategoryID)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_acc_bal_updated ON account_balances (updated_at)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_inventory_product ON inventorylog (ProductID)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_inventory_date ON inventorylog (LogDate)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_transaction_details ON transactiondetails (TransactionID)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_product_details ON transactiondetails (ProductID)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // حذف الجداول بالترتيب العكسي (من التابع إلى المرجع)
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('cache_locks');
        Schema::dropIfExists('cache');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        
        Schema::dropIfExists('inventorylog');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('transactiondetails');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('account_balances');
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('grouppermissions');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('users');
        Schema::dropIfExists('usergroups');
        Schema::dropIfExists('currencies');
    }
};
