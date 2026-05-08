<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE rentals MODIFY status ENUM('pending', 'active', 'completed', 'overdue', 'cancelled') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("UPDATE rentals SET status = 'active' WHERE status = 'pending'");
        DB::statement("ALTER TABLE rentals MODIFY status ENUM('active', 'completed', 'overdue', 'cancelled') NOT NULL DEFAULT 'active'");
    }
};
