<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Make this migration idempotent to avoid "duplicate column" failures.
            if (!Schema::hasColumn('bookings', 'pickup_location')) {
                $table->string('pickup_location')->after('return_date');
            }

            if (!Schema::hasColumn('bookings', 'return_location')) {
                $table->string('return_location')->after('pickup_location');
            }

            if (!Schema::hasColumn('bookings', 'notes')) {
                $table->text('notes')->nullable()->after('return_location');
            }

            if (!Schema::hasColumn('bookings', 'status')) {
                $table->string('status')->default('pending')->after('notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['pickup_location', 'return_location', 'notes', 'status']);
        });
    }
};