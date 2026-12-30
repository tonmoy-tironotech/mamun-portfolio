<?php

namespace Tests\Feature;

use App\Models\MemberCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberCategoriesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_only_admins_can_manage_categories(): void
    {
        $this->get('/admin/member-categories')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())
            ->post('/admin/member-categories', ['name' => 'Visitors', 'position' => 4])
            ->assertRedirect('/student-corner');

        $this->assertDatabaseMissing('member_categories', ['name' => 'Visitors']);
    }

    public function test_admin_can_add_and_rename_a_category_with_a_unique_name(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->post('/admin/member-categories', ['name' => 'Visitors', 'position' => 4])->assertSessionHasNoErrors();
        $this->post('/admin/member-categories', ['name' => 'Visitors', 'position' => 5])->assertSessionHasErrors('name');

        $category = MemberCategory::firstWhere('name', 'Visitors');
        $this->put("/admin/member-categories/{$category->id}", ['name' => 'Visiting Scholars', 'position' => 4])->assertSessionHasNoErrors();
        $this->assertSame('Visiting Scholars', $category->refresh()->name);
    }

    public function test_deleting_a_category_keeps_its_members(): void
    {
        $category = MemberCategory::firstOrFail();
        $student = User::factory()->create(['member_category_id' => $category->id]);

        $this->actingAs(User::factory()->create(['is_admin' => true]))->delete("/admin/member-categories/{$category->id}");

        $this->assertModelMissing($category);
        $this->assertNull($student->refresh()->member_category_id);
    }

    public function test_a_category_can_be_set_at_sign_up_and_changed_by_the_admin(): void
    {
        [$first, $second] = MemberCategory::ordered()->take(2)->get();
        $signUp = [
            'name' => 'A Student',
            'email' => 'student@example.com',
            'student_id' => 'S-1001',
            'education_level' => 'M.Sc',
            'mobile' => '01712345678',
            'password' => 'brand-new-password',
            'password_confirmation' => 'brand-new-password',
        ];

        $this->post('/register', [...$signUp, 'member_category_id' => 9999])->assertSessionHasErrors('member_category_id');
        $this->post('/register', [...$signUp, 'member_category_id' => $first->id])->assertSessionHasNoErrors();

        $student = User::firstWhere('email', 'student@example.com');
        $this->assertSame($first->id, $student->member_category_id);

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->put("/admin/users/{$student->id}", [
                ...$student->only('name', 'email', 'student_id', 'education_level', 'mobile'),
                'member_category_id' => $second->id,
            ])
            ->assertSessionHasNoErrors();
        $this->assertSame($second->id, $student->refresh()->member_category_id);
    }
}
