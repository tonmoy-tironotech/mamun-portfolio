<?php

namespace Tests\Feature;

use App\Models\TeamPhoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TeamPhotosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('uploads');
    }

    /**
     * A real 1x1 PNG, so the test doesn't need the GD extension.
     */
    private function photo(string $name = 'team.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
    }

    public function test_only_admins_can_manage_team_photos(): void
    {
        $this->get('/admin/team-photos')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())
            ->post('/admin/team-photos', ['caption' => 'Team', 'year' => 2026, 'image' => $this->photo()])
            ->assertRedirect('/student-corner');

        $this->assertDatabaseCount('team_photos', 0);
    }

    public function test_admin_can_add_replace_and_delete_a_photo(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->post('/admin/team-photos', ['caption' => 'Team', 'year' => 2026, 'image' => $this->photo()])
            ->assertRedirect('/admin/team-photos');

        $photo = TeamPhoto::sole();
        $firstFile = str_replace('/uploads/', '', $photo->image);
        Storage::disk('uploads')->assertExists($firstFile);

        $this->put("/admin/team-photos/{$photo->id}", ['caption' => 'New caption', 'year' => 2025])->assertSessionHasNoErrors();
        $this->assertSame('New caption', $photo->refresh()->caption);
        Storage::disk('uploads')->assertExists($firstFile);

        $this->put("/admin/team-photos/{$photo->id}", ['caption' => 'New caption', 'year' => 2025, 'image' => $this->photo()]);
        $secondFile = str_replace('/uploads/', '', $photo->refresh()->image);
        Storage::disk('uploads')->assertMissing($firstFile);
        Storage::disk('uploads')->assertExists($secondFile);

        $this->delete("/admin/team-photos/{$photo->id}");
        $this->assertModelMissing($photo);
        Storage::disk('uploads')->assertMissing($secondFile);
    }

    public function test_a_file_that_is_not_an_image_is_refused(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->post('/admin/team-photos', [
                'caption' => 'Team',
                'year' => 2026,
                'image' => UploadedFile::fake()->createWithContent('team.php', '<?php echo 1;'),
            ])
            ->assertSessionHasErrors('image');
    }

    public function test_members_page_shows_the_photos_oldest_first(): void
    {
        TeamPhoto::factory()->create(['year' => 2026]);
        TeamPhoto::factory()->create(['year' => 2020]);

        $this->get('/members')->assertInertia(fn (Assert $page) => $page
            ->has('teamPhotos', 2)
            ->where('teamPhotos.0.year', 2020));
    }
}
