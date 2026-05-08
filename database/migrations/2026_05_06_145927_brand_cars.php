<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Only rename if the source column exists.
        // This prevents failures when the DB schema is already updated.
        Schema::table('cars', function (Blueprint $table) {
            if (Schema::hasColumn('cars', 'make')) {
                $table->renameColumn('make', 'brand');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            if (Schema::hasColumn('cars', 'brand')) {
                $table->renameColumn('brand', 'make');
            }
        });
    }
};


