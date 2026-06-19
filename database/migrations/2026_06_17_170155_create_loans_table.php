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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->decimal('loan_amount', 15, 2);
            $table->string('loan_type',50);
            $table->decimal('interest_rate', 5, 2);
            $table->integer('loan_tenure_months');
            $table->enum('status', ['Pending', 'Approved', 'Rejected', 'Disbursed'])->default('pending');
            $table->timestamps();

            $table->index(['status','created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
