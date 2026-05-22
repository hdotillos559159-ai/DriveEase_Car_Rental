<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $fallbackStaffId = DB::table('staff')->min('id');

        if (! $fallbackStaffId && DB::table('rentals')->whereNull('staff_id')->exists()) {
            throw new RuntimeException('Cannot make rentals.staff_id required because existing rentals have no staff and no staff records exist.');
        }

        if ($fallbackStaffId) {
            DB::table('rentals')
                ->whereNull('staff_id')
                ->update(['staff_id' => $fallbackStaffId]);
        }

        Schema::table('rentals', function (Blueprint $table) {
            $table->unsignedBigInteger('staff_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->unsignedBigInteger('staff_id')->nullable()->change();
        });
    }
};
