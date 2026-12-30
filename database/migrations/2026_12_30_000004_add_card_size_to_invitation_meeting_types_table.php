<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invitation_meeting_types', function (Blueprint $table) {
            $table->string('card_size', 32)
                ->default('square')
                ->after('background_template');
            $table->unsignedInteger('card_width')
                ->default(1080)
                ->after('card_size');
            $table->unsignedInteger('card_height')
                ->default(1080)
                ->after('card_width');
        });

        Schema::table('invitations', function (Blueprint $table) {
            $table->string('card_size', 32)
                ->nullable()
                ->after('background_template');
            $table->unsignedInteger('card_width')
                ->nullable()
                ->after('card_size');
            $table->unsignedInteger('card_height')
                ->nullable()
                ->after('card_width');
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropColumn(['card_size', 'card_width', 'card_height']);
        });

        Schema::table('invitation_meeting_types', function (Blueprint $table) {
            $table->dropColumn(['card_size', 'card_width', 'card_height']);
        });
    }
};
