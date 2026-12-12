<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('website_orders')) {
            Schema::table('website_orders', function (Blueprint $table) {
                if (!Schema::hasColumn('website_orders', 'advance_paid')) {
                    $table->boolean('advance_paid')->default(false)->after('payment_method');
                }
                if (!Schema::hasColumn('website_orders', 'advance_amount')) {
                    $table->decimal('advance_amount', 12, 2)->default(0)->after('advance_paid');
                }
                if (!Schema::hasColumn('website_orders', 'advance_payment_method')) {
                    $table->string('advance_payment_method', 50)->nullable()->after('advance_amount');
                }
                if (!Schema::hasColumn('website_orders', 'advance_sender_number')) {
                    $table->string('advance_sender_number', 100)->nullable()->after('advance_payment_method');
                }
                if (!Schema::hasColumn('website_orders', 'advance_transaction_id')) {
                    $table->string('advance_transaction_id', 120)->nullable()->after('advance_sender_number');
                }
                if (!Schema::hasColumn('website_orders', 'advance_paid_at')) {
                    $table->timestamp('advance_paid_at')->nullable()->after('advance_transaction_id');
                }
                if (!Schema::hasColumn('website_orders', 'due_amount')) {
                    $table->decimal('due_amount', 12, 2)->default(0)->after('advance_paid_at');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('website_orders')) {
            Schema::table('website_orders', function (Blueprint $table) {
                $cols = [
                    'advance_paid',
                    'advance_amount',
                    'advance_payment_method',
                    'advance_sender_number',
                    'advance_transaction_id',
                    'advance_paid_at',
                    'due_amount',
                ];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('website_orders', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
