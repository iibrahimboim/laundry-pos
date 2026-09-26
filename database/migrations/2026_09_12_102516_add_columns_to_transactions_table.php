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
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('transaction_number')->unique()->after('id');
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete()->after('transaction_number');
            $table->decimal('weight', 8, 2)->after('customer_id');
            $table->decimal('price_per_kg', 12, 2)->default(5000)->after('weight');
            $table->decimal('laundry_cost', 12, 2)->after('price_per_kg');
            $table->string('status')->default('Received')->after('laundry_cost');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn([
                'transaction_number',
                'customer_id',
                'weight',
                'price_per_kg',
                'laundry_cost',
                'status',
            ]);
        });
    }
};
