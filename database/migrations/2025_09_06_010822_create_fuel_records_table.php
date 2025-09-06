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
        Schema::create('fuel_records', function (Blueprint $table) {
            $table->id();
            $table->integer('odometer');
            $table->decimal('fuel_amount', 8, 2);
            $table->decimal('fuel_price_per_unit', 8, 2);
            $table->decimal('total_cost', 10, 2);
            $table->string('fuel_type');
            $table->boolean('full_tank')->default(false);
            $table->text('notes')->nullable();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuel_records');
    }
};
