<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_items', function (Blueprint $table) {
            $table->id();

            // payment_id MUST reference payments table
            $table->foreignId('payment_id')
                ->constrained('payments')
                ->cascadeOnDelete();

            // service_id references services table (nullable)
            $table->foreignId('service_id')
                ->nullable()
                ->constrained('services')
                ->nullOnDelete();

            $table->string('item_name');      // snapshot name
            $table->integer('qty')->default(1);
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('line_total', 12, 2)->default(0);

            $table->timestamps();

            // optional indexes
            $table->index('payment_id');
            $table->index('service_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_items');
    }
};
