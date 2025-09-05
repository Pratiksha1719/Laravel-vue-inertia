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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id(); // auto increment primary key
            $table->string('customer_name');
            $table->decimal('amount', 10, 2); // amount with 2 decimal points
            $table->string('payment_method'); // like "card", "cash", "upi"
            $table->string('status'); // like "pending", "completed"
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
