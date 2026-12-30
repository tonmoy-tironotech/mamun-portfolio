<?php

namespace Database\Seeders;

use App\Models\Hobby;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HobbySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Load the initial hobbies. Skipped once any exist, so edits are kept.
     */
    public function run(): void
    {
        if (Hobby::exists()) {
            return;
        }

        foreach (require database_path('data/hobbies.php') as $index => $hobby) {
            Hobby::create([...$hobby, 'position' => $index + 1]);
        }
    }
}
