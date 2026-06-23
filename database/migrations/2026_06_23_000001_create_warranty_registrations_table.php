<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('business_name', 150)->nullable()->after('device_token');
            $table->string('business_code', 80)->nullable()->after('business_name');
            $table->string('business_email', 120)->nullable()->after('business_code');
            $table->string('business_mobile', 45)->nullable()->after('business_email');
            $table->text('business_address')->nullable()->after('business_mobile');
            $table->string('city', 80)->nullable()->after('business_address');
            $table->string('state', 80)->nullable()->after('city');
            $table->string('postal_code', 20)->nullable()->after('state');
            $table->string('gst_number', 50)->nullable()->after('postal_code');
        });

        Schema::create('warranty_registrations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('dealer_id')->constrained('users')->cascadeOnDelete();
            $table->string('warranty_id', 40)->unique();
            $table->string('product_serial_number', 120);
            $table->string('product_name', 150);
            $table->string('model_number', 120)->nullable();
            $table->string('customer_name', 150);
            $table->string('customer_mobile_number', 45);
            $table->string('customer_email', 120)->nullable();
            $table->date('purchase_date');
            $table->date('warranty_start_date');
            $table->date('warranty_end_date');
            $table->text('invoice_path')->nullable();
            $table->string('invoice_name', 255)->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamps();

            $table->index(['dealer_id', 'status']);
            $table->index(['product_name', 'customer_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warranty_registrations');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'business_name',
                'business_code',
                'business_email',
                'business_mobile',
                'business_address',
                'city',
                'state',
                'postal_code',
                'gst_number',
            ]);
        });
    }
};
