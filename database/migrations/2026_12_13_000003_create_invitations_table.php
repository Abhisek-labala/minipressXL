<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_ref_id')
                ->constrained('invitation_employees')
                ->cascadeOnDelete();
            $table->string('employee_id_snapshot');
            $table->string('employee_name_snapshot');
            $table->string('event_title');
            $table->string('speaker_name');
            $table->string('speaker_designation')->nullable();
            $table->string('speaker_topic')->nullable();
            $table->string('venue_name');
            $table->string('venue_address')->nullable();
            $table->string('event_date');
            $table->string('event_time');
            $table->string('recipient_name')->nullable();
            $table->text('caption_text');
            $table->string('action_taken', 32)->default('Generated')->index();
            $table->string('image_path')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};
