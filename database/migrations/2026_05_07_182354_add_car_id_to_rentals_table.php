<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            // Ensure the column exists (fix for SQLSTATE[42S22] Unknown column 'car_id')
            if (!Schema::hasColumn('rentals', 'car_id')) {
                $table->foreignId('car_id')->constrained()->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            if (Schema::hasColumn('rentals', 'car_id')) {
                $table->dropForeign(['car_id']);
                $table->dropColumn('car_id');
            }
        });
    }
};

