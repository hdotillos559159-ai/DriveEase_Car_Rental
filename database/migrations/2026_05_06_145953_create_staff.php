// database/migrations/2024_01_01_000003_create_staff_table.php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('employee_id')->unique();
            $table->string('department')->nullable();
            $table->string('phone')->nullable();
            $table->date('hire_date');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('staff'); }
};