<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->foreignId('meeting_type_id')
                ->nullable()
                ->after('employee_name_snapshot')
                ->constrained('invitation_meeting_types')
                ->nullOnDelete();
            $table->string('meeting_type_name', 120)->nullable()->after('meeting_type_id');
            $table->string('chairperson_name', 120)->nullable()->after('speaker_topic');
            $table->string('chairperson_designation', 150)->nullable()->after('chairperson_name');
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('meeting_type_id');
            $table->dropColumn(['meeting_type_name', 'chairperson_name', 'chairperson_designation']);
        });
    }
};
