<?php

namespace App\Http\Controllers;

use App\Models\Tour;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        return view('home', ['tours' => Tour::query()->orderByDesc('is_featured')->get()]);
    }
}
