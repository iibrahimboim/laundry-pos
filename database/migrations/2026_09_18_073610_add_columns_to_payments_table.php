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
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('transaction_id')->after('id')->unique()->constrained('transactions')->cascadeOnDelete();
            $table->decimal('amount_paid', 12, 2)->after('transaction_id');
            $table->decimal('change', 12, 2)->after('amount_paid');
            $table->string('payment_method')->after('change');
            $table->dateTime('paid_at')->after('payment_method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['transaction_id']);
            $table->dropColumn(['transaction_id', 'amount_paid', 'change', 'payment_method', 'paid_at']);
        });
    }
};
