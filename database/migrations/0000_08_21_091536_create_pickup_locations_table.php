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
        Schema::create('pickup_locations', function (Blueprint $table) {
            $table->id();
            
            $table->string('name');
            $table->text('address');
            $table->decimal('latitude', 10,7);
            $table->decimal('longitude', 10,7);
            $table->text('description');


            $table->enum('storage_enabled', ['Enable', 'Disable'])->default('Disable');
            $table->integer('max_vehicle')->default(0);

            // $table->string('main_photo');
            // $table->string('documentary_photo_1');
            // $table->string('documentary_photo_2');
            // $table->string('documentary_photo_3');
            // $table->string('documentary_photo_4');


            $table->enum('status', ['Inactive','Active'])->default('Inactive');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pickup_locations');
    }
};
