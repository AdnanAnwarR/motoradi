<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('motors', function (Blueprint $table) {
            $table->id();
            $table->string('brand', 60);
            $table->string('model', 100);
            $table->unsignedSmallInteger('year');
            $table->string('color', 40);
            $table->string('plate_number', 20)->unique();
            $table->string('chassis_number', 50)->unique();
            $table->string('engine_number', 50)->unique();
            $table->unsignedInteger('mileage')->nullable();

            $table->boolean('has_stnk')->default(true);
            $table->boolean('has_bpkb')->default(true);
            $table->boolean('has_faktur')->default(false);
            $table->boolean('has_spare_key')->default(false);
            $table->date('tax_expiry_date')->nullable();
            $table->text('condition_notes')->nullable();

            $table->unsignedBigInteger('purchase_price')->default(0);
            $table->unsignedBigInteger('repair_cost')->default(0);
            $table->unsignedBigInteger('sale_price');
            $table->string('photo_path')->nullable();

            $table->string('status', 20)->default('ready')->index();
            $table->foreignId('booked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('booked_at')->nullable();
            $table->string('booking_notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['brand', 'year']);
            $table->index('sale_price');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('motors');
    }
};
