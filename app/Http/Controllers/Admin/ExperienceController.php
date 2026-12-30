<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use App\Support\Html;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ExperienceController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/experiences/Index', [
            'experiences' => Experience::ordered()
                ->paginate(10)
                ->through(fn (Experience $experience) => $experience->only('id', 'title', 'organization', 'period', 'image', 'position')),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/experiences/Form');
    }

    public function store(Request $request): RedirectResponse
    {
        Experience::create([
            ...$this->validated($request),
            'image' => $request->hasFile('image') ? $this->storeImage($request) : null,
        ]);

        return to_route('admin.experiences.index')->with('status', 'Experience added.');
    }

    public function edit(Experience $experience): Response
    {
        return Inertia::render('admin/experiences/Form', [
            'experience' => [...$experience->toPublicArray(), 'position' => $experience->position],
        ]);
    }

    public function update(Request $request, Experience $experience): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $this->deleteImage($experience);
            $data['image'] = $this->storeImage($request);
        } else {
            unset($data['image']);
        }

        $experience->update($data);

        return to_route('admin.experiences.index')->with('status', 'Experience updated.');
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $this->deleteImage($experience);
        $experience->delete();

        return back()->with('status', 'Experience deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $request->merge(['body' => Html::emptyIfBlank($request->input('body'))]);

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'organization' => ['required', 'string', 'max:255'],
            'organization_url' => ['nullable', 'url:http,https', 'max:2048'],
            'period' => ['required', 'string', 'max:100'],
            'body' => ['required', 'string', 'max:60000'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'position' => ['required', 'integer', 'between:0,1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }

    private function storeImage(Request $request): string
    {
        return '/uploads/'.$request->file('image')->store('experiences', 'uploads');
    }

    /**
     * Only uploaded images are removed; the seeded ones live in public/images.
     */
    private function deleteImage(Experience $experience): void
    {
        if (str_starts_with((string) $experience->image, '/uploads/')) {
            Storage::disk('uploads')->delete(substr($experience->image, strlen('/uploads/')));
        }
    }
}
