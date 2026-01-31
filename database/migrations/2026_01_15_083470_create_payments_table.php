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
   Schema::create('payments', function (Blueprint $table) {
    $table->id();
    $table->string('invoice_no')->unique();

    // FK to patients (patients exists before payments)
    $table->foreignId('patient_id')->constrained()->restrictOnDelete();

    // Replace FK to appointments with normal column (NO FK)
    $table->unsignedBigInteger('appointment_id')->nullable();

    $table->timestamp('payment_date')->useCurrent();

    $table->decimal('subtotal', 12, 2)->default(0);
    $table->string('discount_type')->default('fixed');
    $table->decimal('discount_value', 12, 2)->default(0);
    $table->decimal('tax_percent', 5, 2)->default(0);
    $table->decimal('tax_amount', 12, 2)->default(0);

    $table->decimal('total_amount', 12, 2)->default(0);
    $table->decimal('amount_paid', 12, 2)->default(0);
    $table->decimal('change_amount', 12, 2)->default(0);
    $table->decimal('balance_due', 12, 2)->default(0);

    $table->string('payment_method')->default('cash');
    $table->string('status')->default('unpaid');
    $table->text('note')->nullable();

    $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
    $table->timestamps();
});

}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
