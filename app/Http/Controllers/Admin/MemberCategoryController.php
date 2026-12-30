<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MemberCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class MemberCategoryController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/member-categories/Index', [
            'categories' => MemberCategory::ordered()
                ->withCount('users')
                ->get()
                ->map(fn (MemberCategory $category) => $category->only('id', 'name', 'position', 'users_count')),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/member-categories/Form', [
            'nextPosition' => (int) MemberCategory::max('position') + 1,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        MemberCategory::create($this->validated($request));

        return to_route('admin.member-categories.index')->with('status', 'Category added.');
    }

    public function edit(MemberCategory $memberCategory): Response
    {
        return Inertia::render('admin/member-categories/Form', [
            'category' => $memberCategory->only('id', 'name', 'position'),
        ]);
    }

    public function update(Request $request, MemberCategory $memberCategory): RedirectResponse
    {
        $memberCategory->update($this->validated($request, $memberCategory));

        return to_route('admin.member-categories.index')->with('status', 'Category updated.');
    }

    /**
     * Its members stay; the database just clears their category.
     */
    public function destroy(MemberCategory $memberCategory): RedirectResponse
    {
        $memberCategory->delete();

        return back()->with('status', 'Category deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?MemberCategory $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('member_categories')->ignore($category)],
            'position' => ['required', 'integer', 'between:0,1000'],
        ]);
    }
}
