<?php

namespace Tests\Feature;

use App\Models\MemberCategory;
use App\Models\TeamPhoto;
use App\Models\User;
use Database\Seeders\DemoMemberSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class MembersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_anyone_can_open_the_members_page(): void
    {
        $this->get('/members')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Members')
                ->has('current.data', 0)
                ->has('old.data', 0));
    }

    public function test_only_approved_verified_students_are_listed(): void
    {
        User::factory()->create(['name' => 'Listed Student']);
        User::factory()->create(['name' => 'The Admin', 'is_admin' => true]);
        User::factory()->pending()->create(['name' => 'Waiting Student']);
        User::factory()->unverified()->create(['name' => 'Unverified Student']);
        User::factory()->rejected()->create(['name' => 'Rejected Student']);

        $this->get('/members')->assertInertia(fn (Assert $page) => $page
            ->has('current.data', 1)
            ->where('current.data.0.name', 'Listed Student')
            ->has('old.data', 0));
    }

    public function test_current_and_old_students_are_separate_sections_with_totals(): void
    {
        User::factory()->count(2)->create();
        User::factory()->old()->create(['name' => 'Alumni Student']);

        $this->get('/members')->assertInertia(fn (Assert $page) => $page
            ->has('current.data', 2)
            ->where('current.total', 2)
            ->has('old.data', 1)
            ->where('old.total', 1)
            ->where('old.data.0.name', 'Alumni Student'));
    }

    public function test_students_are_listed_alphabetically_with_only_the_public_details(): void
    {
        User::factory()->create(['name' => 'Zara', 'student_id' => 'S-3', 'education_level' => 'PhD', 'mobile' => '01999999999']);
        User::factory()->create([
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'student_id' => 'S-1',
            'education_level' => 'B.Sc',
            'profile_photo' => '/uploads/profiles/alice.jpg',
        ]);

        $response = $this->get('/members');

        $response->assertInertia(fn (Assert $page) => $page
            ->where('current.data.0.name', 'Alice')
            ->where('current.data.0.email', 'alice@example.com')
            ->missing('current.data.0.student_id')
            ->where('current.data.0.education_level', 'B.Sc')
            ->where('current.data.0.profile_photo', '/uploads/profiles/alice.jpg')
            ->where('current.data.1.name', 'Zara')
            ->where('current.data.1.profile_photo', null)
            ->missing('current.data.1.mobile')
            ->missing('current.data.1.password')
            ->missing('current.data.1.approved_at'));

        $response->assertDontSee('01999999999');
    }

    public function test_students_without_details_show_empty_values(): void
    {
        User::factory()->create(['education_level' => null]);

        $this->get('/members')->assertInertia(fn (Assert $page) => $page
            ->where('current.data.0.education_level', null)
            ->where('current.data.0.research_area', null)
            ->where('current.data.0.website', null));
    }

    public function test_each_section_has_its_own_pagination(): void
    {
        User::factory()->count(9)->create();
        User::factory()->count(9)->old()->create();

        $this->get('/members')->assertInertia(fn (Assert $page) => $page
            ->has('current.data', 8)
            ->where('current.last_page', 2)
            ->has('old.data', 8)
            ->where('old.last_page', 2));

        $this->get('/members?current_page=2')->assertInertia(fn (Assert $page) => $page
            ->has('current.data', 1)
            ->where('current.current_page', 2)
            ->has('old.data', 8)
            ->where('old.current_page', 1)
            ->where('old.next_page_url', fn ($url) => str_contains($url, 'current_page=2')));

        $this->get('/members?old_page=2')->assertInertia(fn (Assert $page) => $page
            ->has('old.data', 1)
            ->where('old.current_page', 2)
            ->where('current.current_page', 1));
    }

    public function test_search_engines_are_told_not_to_list_the_page(): void
    {
        $this->get('/members')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_faculty_are_listed_apart_from_students(): void
    {
        User::factory()->create(['name' => 'Dr Faculty', 'member_status' => 'faculty']);
        User::factory()->pending()->create(['member_status' => 'faculty']);

        $this->get('/members')->assertInertia(fn (Assert $page) => $page
            ->has('faculty', 1)
            ->where('faculty.0.name', 'Dr Faculty')
            ->has('current.data', 0)
            ->has('old.data', 0));
    }

    public function test_alumni_are_grouped_in_category_order_and_show_their_career_but_not_their_email(): void
    {
        MemberCategory::query()->delete();
        $second = MemberCategory::create(['name' => 'A second heading', 'position' => 2]);
        $first = MemberCategory::create(['name' => 'Z first heading', 'position' => 1]);

        User::factory()->old()->create(['name' => 'Aaron', 'member_category_id' => null]);
        User::factory()->old()->create(['name' => 'Bella', 'member_category_id' => $second->id]);
        User::factory()->old()->create([
            'name' => 'Dana',
            'member_category_id' => $first->id,
            'member_years' => '2022-2026',
            'thesis_title' => 'Speech in noise',
            'first_position' => 'Researcher',
            'current_position' => 'Senior Researcher',
        ]);

        $this->get('/members')->assertInertia(fn (Assert $page) => $page
            ->where('old.data.0.name', 'Dana')
            ->where('old.data.0.group', 'Z first heading')
            ->where('old.data.0.member_years', '2022-2026')
            ->where('old.data.0.thesis_title', 'Speech in noise')
            ->where('old.data.0.first_position', 'Researcher')
            ->where('old.data.0.current_position', 'Senior Researcher')
            ->missing('old.data.0.email')
            ->where('old.data.1.group', 'A second heading')
            ->where('old.data.2.group', 'Other Alumni'));
    }

    public function test_admin_can_edit_member_details_but_only_with_a_web_link(): void
    {
        $student = User::factory()->create();
        $data = [
            ...$student->only('name', 'email', 'student_id', 'education_level', 'mobile'),
            'member_status' => 'old',
            'research_area' => 'Speech Processing',
            'website' => 'https://example.com/me',
            'thesis_title' => 'Speech in noise',
        ];

        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->put("/admin/users/{$student->id}", [...$data, 'website' => 'javascript:alert(1)'])->assertSessionHasErrors('website');
        $this->put("/admin/users/{$student->id}", $data)->assertSessionHasNoErrors();

        $student->refresh();
        $this->assertSame('old', $student->member_status);
        $this->assertSame('Speech Processing', $student->research_area);
        $this->assertSame('https://example.com/me', $student->website);
        $this->assertSame('Speech in noise', $student->thesis_title);
    }

    public function test_demo_members_seed_once_with_photos_that_exist(): void
    {
        $this->seed(DemoMemberSeeder::class);
        $this->seed(DemoMemberSeeder::class);

        $this->assertDatabaseCount('users', 16);
        $this->assertDatabaseCount('team_photos', 9);

        foreach ([...User::pluck('profile_photo'), ...TeamPhoto::pluck('image')] as $image) {
            $this->assertFileExists(public_path($image));
        }

        $this->get('/members')->assertInertia(fn (Assert $page) => $page
            ->has('current.data', 8)
            ->has('old.data', 8)
            ->where('old.data.0.group', 'PhD Students')
            ->where('old.data.7.group', 'Visiting Scholars'));
    }
}
