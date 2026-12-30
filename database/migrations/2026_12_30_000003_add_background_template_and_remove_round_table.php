<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invitation_meeting_types', function (Blueprint $table) {
            $table->string('background_template', 64)
                ->default('classic_crimson')
                ->after('requires_chairperson');
        });

        if (Schema::hasColumn('invitation_meeting_types', 'show_round_table')) {
            Schema::table('invitation_meeting_types', function (Blueprint $table) {
                $table->dropColumn('show_round_table');
            });
        }

        Schema::table('invitations', function (Blueprint $table) {
            $table->string('background_template', 64)
                ->nullable()
                ->after('meeting_type_name');
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropColumn('background_template');
        });

        Schema::table('invitation_meeting_types', function (Blueprint $table) {
            $table->boolean('show_round_table')->default(false)->after('requires_chairperson');
            $table->dropColumn('background_template');
        });
    }
};
