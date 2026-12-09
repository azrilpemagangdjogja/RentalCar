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
        Schema::create('breadcrumbs', function (Blueprint $table) {
            $table->id();
            $table->string('user_history');
            $table->string('user_history_description');

            $table->string('mitra_pickup_location');
            $table->string('mitra_pickup_location_description');
            $table->string('mitra_vehicle_index');
            $table->string('mitra_vehicle_index_description');
            $table->string('mitra_vehicle_create');
            $table->string('mitra_vehicle_create_description');
            $table->string('mitra_vehicle_show');
            $table->string('mitra_vehicle_show_description');
            $table->string('mitra_vehicle_edit');
            $table->string('mitra_vehicle_edit_description');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('breadcrumbs');
    }
};
