<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_ref_id')
                ->constrained('employees')
                ->restrictOnDelete();
            $table->string('employee_id_snapshot')->index();
            $table->string('employee_name_snapshot');
            $table->string('doctor_name');
            $table->string('pharmacy_name');
            $table->string('action_taken', 32)->index();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
