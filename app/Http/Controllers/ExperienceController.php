<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Inertia\Inertia;
use Inertia\Response;

class ExperienceController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Experience', [
            'experiences' => Experience::ordered()->get()->map(fn (Experience $experience) => $experience->toPublicArray()),
        ]);
    }
}
