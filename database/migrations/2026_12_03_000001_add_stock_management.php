<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Stock management (Business plan).
 *
 * - business_setup.plan: core | business. Existing businesses keep everything (business).
 * - stock_items: parts and materials, with quantity on hand, cost, sell price and reorder level.
 * - stock_movements: every change to a stock level (received, used on a job, count correction).
 * - job_items.stock_item_id / stock_deducted: a job line can use a stock item; stock_deducted
 *   is how much has been taken off stock for that line, so changes post only the difference.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('business_setup', 'plan')) {
            Schema::table('business_setup', fn (Blueprint $t) => $t->string('plan', 20)->default('business'));
        }

        Schema::create('stock_items', function (Blueprint $t) {
            $t->id();
            $t->string('business_id', 30)->index();
            $t->string('sku', 40)->nullable();
            $t->string('name');
            $t->string('unit', 20)->default('each');
            $t->decimal('quantity_on_hand', 12, 2)->default(0);
            $t->decimal('reorder_level', 12, 2)->nullable();
            $t->decimal('unit_cost', 10, 2)->default(0);
            $t->decimal('sell_price', 10, 2)->nullable();
            $t->string('supplier')->nullable();
            $t->text('notes')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('stock_movements', function (Blueprint $t) {
            $t->id();
            $t->string('business_id', 30)->index();
            $t->foreignId('stock_item_id')->index();
            $t->string('type', 20);                 // received | used | job | job_return | correction
            $t->decimal('quantity', 12, 2);          // signed: + into stock, - out of stock
            $t->decimal('balance_after', 12, 2);
            $t->string('job_id', 30)->nullable()->index();
            $t->foreignId('user_id')->nullable();
            $t->string('note')->nullable();
            $t->timestamps();
        });

        Schema::table('job_items', function (Blueprint $t) {
            $t->foreignId('stock_item_id')->nullable()->after('job_id');
            $t->decimal('stock_deducted', 12, 2)->default(0)->after('stock_item_id');
        });

        // Same reason as 2026_11_12_000001: close Supabase's REST API to the new tables.
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE public.stock_items ENABLE ROW LEVEL SECURITY');
            DB::statement('ALTER TABLE public.stock_movements ENABLE ROW LEVEL SECURITY');
        }
    }

    public function down(): void
    {
        Schema::table('job_items', function (Blueprint $t) {
            $t->dropColumn(['stock_item_id', 'stock_deducted']);
        });
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('stock_items');
        if (Schema::hasColumn('business_setup', 'plan')) {
            Schema::table('business_setup', fn (Blueprint $t) => $t->dropColumn('plan'));
        }
    }
};
