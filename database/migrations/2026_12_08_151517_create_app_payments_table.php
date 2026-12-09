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
        Schema::create('app_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('fee_amount');
            $table->string('qris_photo');
            $table->string('merchant_name');
            $table->enum('fee_type', ['Fixed', 'Percentage']);
            $table->enum('fee_payers', ['Customer', 'Mitra']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_payments');
    }
};
