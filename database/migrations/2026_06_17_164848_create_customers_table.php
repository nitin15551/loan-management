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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('full_name',50);
            $table->string('mobile_number',15);
            $table->string('email',100)->unique();
            $table->string('pan_number',10)->unique();
            $table->string('aadhar_number',12)->unique();
            $table->decimal('monthly_income', 15, 2);
            $table->timestamps();

            // Composite index for datatable search optimization
            $table->index(['full_name','mobile_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
