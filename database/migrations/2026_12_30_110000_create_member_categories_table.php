<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * People who already exist get the category their education level suggests.
     */
    public function up(): void
    {
        Schema::create('member_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('member_category_id')->nullable()->after('member_status')->constrained()->nullOnDelete();
        });

        $patterns = [
            'PhD Students' => '/\bph\.?\s*d|doctor/i',
            'Master Students' => '/\bm\.?\s*(sc|s|eng|phil)\b|master/i',
            'Undergraduate Students' => '/\bb\.?\s*(sc|s|eng)\b|bachelor|undergrad/i',
        ];
        $ids = [];

        foreach (array_keys($patterns) as $index => $name) {
            $ids[$name] = DB::table('member_categories')->insertGetId([
                'name' => $name,
                'position' => $index + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach (DB::table('users')->whereNotNull('education_level')->get(['id', 'education_level']) as $user) {
            foreach ($patterns as $name => $pattern) {
                if (preg_match($pattern, $user->education_level)) {
                    DB::table('users')->where('id', $user->id)->update(['member_category_id' => $ids[$name]]);

                    break;
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('member_category_id');
        });

        Schema::dropIfExists('member_categories');
    }
};
