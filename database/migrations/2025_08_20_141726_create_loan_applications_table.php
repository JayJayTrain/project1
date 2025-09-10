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
        Schema::create('loan_applications', function (Blueprint $table) {
            $table->id();

            // 1. Company & Contact Details
            $table->string('legal_name');
            $table->string('business_type');
            $table->string('registration_number')->nullable();
            $table->string('address');
            $table->string('region');
            $table->string('contact_person');
            $table->string('contact_role')->nullable();
            $table->string('contact_phone');
            $table->string('contact_email');

            // 2. Business Profile
            $table->integer('years_operation')->nullable();
            $table->integer('staff_count')->nullable();
            $table->string('ownership_type')->nullable();
            $table->string('parent_company')->nullable();
            $table->text('suppliers')->nullable();

            // 3. Financial Indicators
            $table->decimal('annual_revenue', 15, 2)->nullable();
            $table->decimal('avg_monthly_purchases', 15, 2)->nullable();
            $table->decimal('largest_invoice', 15, 2)->nullable();
            $table->string('bank_account')->nullable();
            $table->string('tax_certificate')->nullable();

            // 4. Payment Behavior
            $table->decimal('current_credit_limit', 15, 2)->nullable();
            $table->decimal('requested_credit_limit', 15, 2);
            $table->integer('avg_payment_period')->nullable();
            $table->text('past_defaults')->nullable();
            $table->text('trade_references')->nullable();

            // 5. Credit Request
            $table->decimal('credit_amount', 15, 2);
            $table->string('payment_terms');

            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('loan_applications');
    }
};


