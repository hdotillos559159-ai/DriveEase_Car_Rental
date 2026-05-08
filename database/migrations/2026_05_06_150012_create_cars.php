<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();

            // ✅ FIXED: match your seeder
            $table->string('brand');
            $table->string('model');
            $table->year('year');

            $table->string('plate_number')->unique();
            $table->string('color');

            $table->enum('category', [
                'economy', 'sedan', 'suv', 'luxury', 'van', 'truck'
            ]);

            $table->decimal('daily_rate', 8, 2);

            $table->enum('status', [
                'available', 'rented', 'maintenance', 'unavailable'
            ])->default('available');

            $table->integer('seats');
            $table->string('fuel_type')->default('gasoline');
            $table->string('transmission')->default('automatic');
            $table->integer('mileage')->default(0);

            $table->string('image')->nullable();
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('cars');
    }
};