<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            // Re-add/ensure the column exists even if previous attempts didn't apply.
            if (!Schema::hasColumn('rentals', 'car_id')) {
                $table->foreignId('car_id')->nullable()->constrained()->nullOnDelete();
            }
        });

        // Hard ensure (covers cases where column exists without FK / schema cache weirdness)
        Schema::table('rentals', function (Blueprint $table) {
            if (!Schema::hasColumn('rentals', 'car_id')) {
                $table->unsignedBigInteger('car_id')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            if (Schema::hasColumn('rentals', 'car_id')) {
                $table->dropColumn('car_id');
            }
        });
    }
};

