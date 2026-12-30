<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hobby;
use App\Support\Html;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class HobbyController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/hobbies/Index', [
            'hobbies' => Hobby::ordered()
                ->paginate(10)
                ->through(fn (Hobby $hobby) => $hobby->only('id', 'title', 'image', 'position')),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/hobbies/Form');
    }

    public function store(Request $request): RedirectResponse
    {
        Hobby::create([
            ...$this->validated($request),
            'image' => $request->hasFile('image') ? $this->storeImage($request) : null,
        ]);

        return to_route('admin.hobbies.index')->with('status', 'Hobby added.');
    }

    public function edit(Hobby $hobby): Response
    {
        return Inertia::render('admin/hobbies/Form', [
            'hobby' => [...$hobby->toPublicArray(), 'position' => $hobby->position],
        ]);
    }

    public function update(Request $request, Hobby $hobby): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $this->deleteImage($hobby);
            $data['image'] = $this->storeImage($request);
        } else {
            unset($data['image']);
        }

        $hobby->update($data);

        return to_route('admin.hobbies.index')->with('status', 'Hobby updated.');
    }

    public function destroy(Hobby $hobby): RedirectResponse
    {
        $this->deleteImage($hobby);
        $hobby->delete();

        return back()->with('status', 'Hobby deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $request->merge(['body' => Html::emptyIfBlank($request->input('body'))]);

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:60000'],
            'position' => ['required', 'integer', 'between:0,1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }

    private function storeImage(Request $request): string
    {
        return '/uploads/'.$request->file('image')->store('hobbies', 'uploads');
    }

    /**
     * Only uploaded images are removed; the seeded ones live in public/images.
     */
    private function deleteImage(Hobby $hobby): void
    {
        if (str_starts_with((string) $hobby->image, '/uploads/')) {
            Storage::disk('uploads')->delete(substr($hobby->image, strlen('/uploads/')));
        }
    }
}
