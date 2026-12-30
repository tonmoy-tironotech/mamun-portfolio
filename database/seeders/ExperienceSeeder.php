<?php

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Load the initial experience entries. Skipped once any exist, so edits are kept.
     */
    public function run(): void
    {
        if (Experience::exists()) {
            return;
        }

        foreach (require database_path('data/experiences.php') as $index => $experience) {
            Experience::create([...$experience, 'position' => $index + 1]);
        }
    }
}
