<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Shown on the public Members page. All optional; the last four are for alumni.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('research_area')->nullable()->after('education_level');
            $table->string('website', 2048)->nullable()->after('research_area');
            $table->string('member_years', 30)->nullable()->after('member_status');
            $table->string('thesis_title', 500)->nullable()->after('member_years');
            $table->string('first_position')->nullable()->after('thesis_title');
            $table->string('current_position')->nullable()->after('first_position');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['research_area', 'website', 'member_years', 'thesis_title', 'first_position', 'current_position']);
        });
    }
};
