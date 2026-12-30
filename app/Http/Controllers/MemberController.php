<?php

namespace App\Http\Controllers;

use App\Models\TeamPhoto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class MemberController extends Controller
{
    private const PER_PAGE = 8;

    public function index(Request $request): Response
    {
        $response = Inertia::render('Members', [
            'faculty' => $this->faculty(),
            'current' => $this->current(),
            'old' => $this->alumni(),
            'teamPhotos' => TeamPhoto::orderBy('year')->orderBy('id')->get(['id', 'caption', 'year', 'image']),
        ])->toResponse($request);

        // Emails are public on this page, but search engines shouldn't list them
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function faculty(): Collection
    {
        return User::approvedStudents()
            ->where('member_status', 'faculty')
            ->orderBy('name')
            ->get()
            ->map(fn (User $member) => $this->publicDetails($member));
    }

    /**
     * Current members and alumni each page on their own query value, so
     * turning a page in one never moves the other.
     */
    private function current(): LengthAwarePaginator
    {
        return User::approvedStudents()
            ->where('member_status', 'current')
            ->orderBy('name')
            ->paginate(self::PER_PAGE, pageName: 'current_page')
            ->withQueryString()
            ->through(fn (User $member) => $this->publicDetails($member));
    }

    /**
     * Alumni in category order, then by name. Those without a category come last.
     */
    private function alumni(): LengthAwarePaginator
    {
        return User::approvedStudents()
            ->with('memberCategory')
            ->leftJoin('member_categories', 'member_categories.id', '=', 'users.member_category_id')
            ->select('users.*')
            ->where('member_status', 'old')
            ->orderByRaw('case when member_categories.id is null then 1 else 0 end')
            ->orderBy('member_categories.position')
            ->orderBy('member_categories.name')
            ->orderBy('users.name')
            ->paginate(self::PER_PAGE, pageName: 'old_page')
            ->withQueryString()
            ->through(fn (User $member) => [
                ...$member->only('id', 'name', 'profile_photo', 'website', 'member_years', 'thesis_title', 'first_position', 'current_position'),
                'group' => $member->memberCategory?->name ?? 'Other Alumni',
            ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function publicDetails(User $member): array
    {
        return $member->only('id', 'name', 'email', 'education_level', 'research_area', 'website', 'profile_photo');
    }
}
