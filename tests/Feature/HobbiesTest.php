<?php

namespace Tests\Feature;

use App\Models\Hobby;
use App\Models\User;
use Database\Seeders\HobbySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class HobbiesTest extends TestCase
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
    private function hobbyData(array $overrides = []): array
    {
        return [
            'title' => 'Reading',
            'body' => '<p>Novels</p>',
            'position' => 0,
            ...$overrides,
        ];
    }

    /**
     * A real 1x1 PNG, so the test doesn't need the GD extension.
     */
    private function image(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('hobby.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
    }

    public function test_seeded_entries_are_listed_once_in_order_with_images_that_exist(): void
    {
        $this->seed(HobbySeeder::class);
        $this->seed(HobbySeeder::class);

        $this->get('/hobbies')->assertInertia(fn (Assert $page) => $page
            ->component('Hobbies')
            ->has('hobbies', 4)
            ->where('hobbies.0.title', 'Volunteering')
            ->where('hobbies.3.title', 'Writing Poetry and Reading Mystery Novels'));

        foreach (Hobby::pluck('image') as $image) {
            $this->assertFileExists(public_path($image));
        }
    }

    public function test_only_admins_can_manage_hobby(): void
    {
        $this->get('/admin/hobbies')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())
            ->post('/admin/hobbies', $this->hobbyData())
            ->assertRedirect('/student-corner');

        $this->assertDatabaseCount('hobbies', 0);
    }

    public function test_admin_can_add_edit_and_delete_an_entry_with_its_image(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->post('/admin/hobbies', $this->hobbyData(['image' => $this->image()]))->assertSessionHasNoErrors();
        $hobby = Hobby::sole();
        $file = str_replace('/uploads/', '', $hobby->image);
        Storage::disk('uploads')->assertExists($file);

        $this->put("/admin/hobbies/{$hobby->id}", $this->hobbyData(['title' => 'Travelling']))->assertSessionHasNoErrors();
        $this->assertSame('Travelling', $hobby->refresh()->title);
        Storage::disk('uploads')->assertExists($file);

        $this->delete("/admin/hobbies/{$hobby->id}");
        $this->assertModelMissing($hobby);
        Storage::disk('uploads')->assertMissing($file);
    }

    public function test_blank_descriptions_are_refused(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->post('/admin/hobbies', $this->hobbyData(['body' => '<p></p>']))
            ->assertSessionHasErrors('body');
    }

    public function test_scripts_in_a_description_never_reach_the_page(): void
    {
        Hobby::create($this->hobbyData(['body' => '<p>Safe</p><script>alert(1)</script>']));

        $this->get('/hobbies')->assertInertia(fn (Assert $page) => $page->where('hobbies.0.body', '<p>Safe</p>'));
    }
}
