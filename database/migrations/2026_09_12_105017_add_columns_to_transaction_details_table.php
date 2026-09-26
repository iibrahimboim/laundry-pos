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
        Schema::table('transaction_details', function (Blueprint $table) {
            $table->foreignId('transaction_id')->after('id')->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('clothing_type_id')->after('transaction_id')->constrained('clothing_types')->cascadeOnDelete();
            $table->integer('quantity')->after('clothing_type_id');
            $table->decimal('price', 12, 2)->after('quantity');
            $table->decimal('subtotal', 12, 2)->after('price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaction_details', function (Blueprint $table) {
            $table->dropForeign(['transaction_id']);
            $table->dropForeign(['clothing_type_id']);
            $table->dropColumn([
                'transaction_id',
                'clothing_type_id',
                'quantity',
                'price',
                'subtotal',
            ]);
        });
    }
};
