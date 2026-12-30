<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class TeamPhotoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/team-photos/Index', [
            'photos' => TeamPhoto::query()
                ->orderBy('year')
                ->orderBy('id')
                ->paginate(10)
                ->through(fn (TeamPhoto $photo) => $photo->only('id', 'caption', 'year', 'image')),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/team-photos/Form');
    }

    public function store(Request $request): RedirectResponse
    {
        TeamPhoto::create([
            ...$this->validated($request, imageRequired: true),
            'image' => $this->storeImage($request),
        ]);

        return to_route('admin.team-photos.index')->with('status', 'Team photo added.');
    }

    public function edit(TeamPhoto $teamPhoto): Response
    {
        return Inertia::render('admin/team-photos/Form', [
            'photo' => $teamPhoto->only('id', 'caption', 'year', 'image'),
        ]);
    }

    public function update(Request $request, TeamPhoto $teamPhoto): RedirectResponse
    {
        $data = $this->validated($request, imageRequired: false);

        if ($request->hasFile('image')) {
            $this->deleteImage($teamPhoto);
            $data['image'] = $this->storeImage($request);
        } else {
            unset($data['image']);
        }

        $teamPhoto->update($data);

        return to_route('admin.team-photos.index')->with('status', 'Team photo updated.');
    }

    public function destroy(TeamPhoto $teamPhoto): RedirectResponse
    {
        $this->deleteImage($teamPhoto);
        $teamPhoto->delete();

        return back()->with('status', 'Team photo deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, bool $imageRequired): array
    {
        return $request->validate([
            'caption' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'between:1950,2100'],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }

    private function storeImage(Request $request): string
    {
        return '/uploads/'.$request->file('image')->store('team', 'uploads');
    }

    /**
     * Only uploaded photos are removed; the demo ones live in public/images.
     */
    private function deleteImage(TeamPhoto $photo): void
    {
        if (str_starts_with($photo->image, '/uploads/')) {
            Storage::disk('uploads')->delete(substr($photo->image, strlen('/uploads/')));
        }
    }
}
