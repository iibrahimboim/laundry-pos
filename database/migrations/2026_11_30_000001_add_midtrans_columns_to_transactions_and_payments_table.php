<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('midtrans_order_id', 100)->nullable()->index()->after('estimated_ready_at');
            $table->string('midtrans_snap_token')->nullable()->after('midtrans_order_id');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('midtrans_order_id', 100)->nullable()->index()->after('transaction_id');
            $table->string('midtrans_transaction_id', 100)->nullable()->after('midtrans_order_id');
            $table->string('midtrans_payment_type', 50)->nullable()->after('payment_method');
        });
    }

    public function down(): voida
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['midtrans_order_id']);
            $table->dropColumn(['midtrans_order_id', 'midtrans_transaction_id', 'midtrans_payment_type']);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['midtrans_order_id']);
            $table->dropColumn(['midtrans_order_id', 'midtrans_snap_token']);
        });
    }
};
