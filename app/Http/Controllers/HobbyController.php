<?php

namespace App\Http\Controllers;

use App\Models\Hobby;
use Inertia\Inertia;
use Inertia\Response;

class HobbyController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Hobbies', [
            'hobbies' => Hobby::ordered()->get()->map(fn (Hobby $hobby) => $hobby->toPublicArray()),
        ]);
    }
}
