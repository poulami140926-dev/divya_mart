<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sellers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('application_number', 32)->unique();

            // Step 1: Personal Details
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('phone', 15);
            $table->string('alternate_phone', 15)->nullable();

            // Step 2: Shop Details
            $table->string('shop_name');
            $table->string('shop_slug')->unique();
            $table->string('business_type', 60);
            $table->string('primary_category', 80);
            $table->text('shop_description')->nullable();
            $table->string('shop_logo')->nullable();

            // Step 3: Business Address & KYC
            $table->string('address_line_1');
            $table->string('address_line_2')->nullable();
            $table->string('city', 100);
            $table->string('state', 100);
            $table->string('pincode', 10);
            $table->string('gstin', 20)->nullable();
            $table->string('pan_number', 15);

            // Step 4: Bank & Payout Details
            $table->string('bank_account_name');
            $table->string('bank_name');
            $table->string('bank_account_number', 30);
            $table->string('ifsc_code', 15);

            $table->string('status', 30)->default('pending');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sellers');
    }
};
