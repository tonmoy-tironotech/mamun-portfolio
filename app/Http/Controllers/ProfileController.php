<?php

namespace App\Http\Controllers;

use App\Models\MemberCategory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function edit(): Response
    {
        return Inertia::render('admin/Profile');
    }

    public function editStudent(Request $request): Response
    {
        return Inertia::render('StudentProfile', [
            'details' => $request->user()->only(
                'student_id',
                'member_status',
                'education_level',
                'mobile',
                'member_category_id',
                'research_area',
                'website',
                'member_years',
                'thesis_title',
                'first_position',
                'current_position',
            ),
            'categories' => MemberCategory::ordered()->get(['id', 'name']),
        ]);
    }

    /**
     * The details a student may change themselves. The student ID and member
     * status stay with the admin, who approved the account based on them.
     */
    public function updateDetails(Request $request): RedirectResponse
    {
        $rules = [
            'education_level' => ['required', 'string', 'max:100'],
            'mobile' => ['required', 'string', 'regex:'.User::MOBILE_PATTERN],
            'member_category_id' => ['nullable', 'integer', Rule::exists('member_categories', 'id')],
            'research_area' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url:http,https', 'max:2048'],
        ];

        if ($request->user()->member_status === 'old') {
            $rules += [
                'member_years' => ['nullable', 'string', 'max:30'],
                'thesis_title' => ['nullable', 'string', 'max:500'],
                'first_position' => ['nullable', 'string', 'max:255'],
                'current_position' => ['nullable', 'string', 'max:255'],
            ];
        }

        $request->user()->update($request->validate($rules, [], [
            'education_level' => 'education level',
            'member_category_id' => 'category',
        ]));

        return back()->with('status', 'Details updated.');
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $user->fill($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
        ]));

        $emailChanged = $user->isDirty('email');

        if ($emailChanged && ! $user->is_admin) {
            $user->forceFill(['email_verified_at' => null])->save();
            $user->sendEmailVerificationCode();

            return to_route('verification.notice');
        }

        $user->save();

        return back()->with('status', 'Profile updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update(['password' => $validated['password']]);

        return back()->with('status', 'Password changed.');
    }

    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $request->user()->replaceProfilePhoto($request->file('photo'));

        return back()->with('status', 'Profile photo updated.');
    }

    public function destroyPhoto(Request $request): RedirectResponse
    {
        $request->user()->removeProfilePhoto();

        return back()->with('status', 'Profile photo removed.');
    }
}
