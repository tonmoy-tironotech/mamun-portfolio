<?php

namespace Tests\Feature;

use App\Models\Experience;
use App\Models\User;
use Database\Seeders\ExperienceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ExperiencesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('uploads');
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function experienceData(array $overrides = []): array
    {
        return [
            'title' => 'Lecturer',
            'organization' => 'CUET',
            'organization_url' => 'https://www.cuet.ac.bd/',
            'period' => '2023-Present',
            'body' => '<p>Teaching</p>',
            'skills' => 'Teaching',
            'position' => 0,
            ...$overrides,
        ];
    }

    /**
     * A real 1x1 PNG, so the test doesn't need the GD extension.
     */
    private function image(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('job.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
    }

    public function test_seeded_entries_are_listed_once_in_order_with_images_that_exist(): void
    {
        $this->seed(ExperienceSeeder::class);
        $this->seed(ExperienceSeeder::class);

        $this->get('/experience')->assertInertia(fn (Assert $page) => $page
            ->component('Experience')
            ->has('experiences', 4)
            ->where('experiences.0.title', 'Research Assistant')
            ->where('experiences.3.title', 'Hardware Design Intern'));

        foreach (Experience::pluck('image') as $image) {
            $this->assertFileExists(public_path($image));
        }
    }

    public function test_only_admins_can_manage_experience(): void
    {
        $this->get('/admin/experiences')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())
            ->post('/admin/experiences', $this->experienceData())
            ->assertRedirect('/student-corner');

        $this->assertDatabaseCount('experiences', 0);
    }

    public function test_admin_can_add_edit_and_delete_an_entry_with_its_image(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->post('/admin/experiences', $this->experienceData(['image' => $this->image()]))->assertSessionHasNoErrors();
        $experience = Experience::sole();
        $file = str_replace('/uploads/', '', $experience->image);
        Storage::disk('uploads')->assertExists($file);

        $this->put("/admin/experiences/{$experience->id}", $this->experienceData(['title' => 'Assistant Professor']))->assertSessionHasNoErrors();
        $this->assertSame('Assistant Professor', $experience->refresh()->title);
        Storage::disk('uploads')->assertExists($file);

        $this->delete("/admin/experiences/{$experience->id}");
        $this->assertModelMissing($experience);
        Storage::disk('uploads')->assertMissing($file);
    }

    public function test_blank_descriptions_and_unsafe_links_are_refused(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->post('/admin/experiences', $this->experienceData(['body' => '<p></p>', 'organization_url' => 'javascript:alert(1)']))
            ->assertSessionHasErrors(['body', 'organization_url']);
    }

    public function test_scripts_in_a_description_never_reach_the_page(): void
    {
        Experience::create($this->experienceData(['body' => '<p>Safe</p><script>alert(1)</script>']));

        $this->get('/experience')->assertInertia(fn (Assert $page) => $page->where('experiences.0.body', '<p>Safe</p>'));
    }
}
