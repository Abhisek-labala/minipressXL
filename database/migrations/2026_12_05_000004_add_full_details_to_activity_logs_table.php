<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->string('doctor_qualification')->nullable()->after('doctor_name');
            $table->string('clinic_name')->nullable()->after('doctor_qualification');
            $table->text('clinic_contact')->nullable()->after('clinic_name');
            $table->json('pharmacies_details')->nullable()->after('pharmacy_name');
            $table->string('org_name')->nullable()->after('pharmacies_details');
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropColumn([
                'doctor_qualification',
                'clinic_name',
                'clinic_contact',
                'pharmacies_details',
                'org_name',
            ]);
        });
    }
};
