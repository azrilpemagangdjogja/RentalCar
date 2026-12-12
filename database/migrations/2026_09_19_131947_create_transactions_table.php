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
            $table->id();
            $table->foreignId('customer_id')
                ->constrained('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('mitra_id')
                ->constrained('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('violator_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->nullOnUpdate();

            $table->foreignId('vehicle_id')
                ->constrained('vehicles')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('location_id')
                ->constrained('pickup_locations')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->string('payment_photo')->nullable();
            $table->string('coming_photo')->nullable();
            $table->unsignedInteger('rental_time')->nullable();
            $table->unsignedInteger('fee_amount');
            $table->string('fee_type');
            $table->string('fee_payer');
            $table->string('fee_income');
            $table->integer('rental_price');
            $table->integer('total_price');
            $table->integer('mitra_income');
            $table->enum('status', ['Pending', 'Unpaid', 'In Progress', 'Completed', 'Waiting', 'Upcoming', 'Cancelled', 'Rejected', 'Expired', 'Awaiting Pickup', 'Awaiting Return', 'Not Coming', 'Not Return'])->default('Pending');
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->text('rejected_reason')->nullable();
            // $table->enum('message_sender', ['Sended', 'Unsended'])->default('Unsended');
            // $table->date('end_date')->nullable();
            $table->timestamps();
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
