<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitation_meeting_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('short_code', 24)->nullable();
            $table->string('hero_title', 150)->nullable();
            $table->boolean('requires_chairperson')->default(false);
            $table->boolean('show_round_table')->default(true);
            $table->boolean('is_active')->default(true)->index();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();

        DB::table('invitation_meeting_types')->insert([
            [
                'name' => 'Departmental Meeting',
                'short_code' => null,
                'hero_title' => 'DEPARTMENTAL MEETING',
                'requires_chairperson' => false,
                'show_round_table' => true,
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Round Table Meeting',
                'short_code' => 'RTM',
                'hero_title' => 'ROUND TABLE MEETING',
                'requires_chairperson' => false,
                'show_round_table' => true,
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'CME with Speaker',
                'short_code' => 'CME',
                'hero_title' => 'CONTINUING MEDICAL EDUCATION',
                'requires_chairperson' => false,
                'show_round_table' => false,
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'CME with Speaker & Chairperson',
                'short_code' => 'CME',
                'hero_title' => 'CONTINUING MEDICAL EDUCATION',
                'requires_chairperson' => true,
                'show_round_table' => false,
                'is_active' => true,
                'sort_order' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_meeting_types');
    }
};
