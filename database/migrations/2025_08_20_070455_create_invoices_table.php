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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->constrained()->restrictOnDelete();
            $table->string('number')->index(); // np. 2025/08/0001
            $table->date('issue_date');
            $table->date('sale_date')->nullable();
            $table->date('payment_date')->nullable();
            $table->string('payment_method')->default('przelew');
            $table->decimal('total_netto', 12, 2);
            $table->decimal('total_vat', 12, 2);
            $table->decimal('total_brutto', 12, 2);
            $table->string('status')->default('issued'); // issued|sent|paid|void
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
