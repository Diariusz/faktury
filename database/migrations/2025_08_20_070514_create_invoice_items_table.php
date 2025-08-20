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
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('quantity', 12, 3);
            $table->string('unit', 20)->default('szt.');
            $table->decimal('unit_price_netto', 12, 2);
            $table->decimal('vat_rate', 5, 2); // np. 23.00
            $table->decimal('value_netto', 12, 2);
            $table->decimal('value_vat', 12, 2);
            $table->decimal('value_brutto', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
