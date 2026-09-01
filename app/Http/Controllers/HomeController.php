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
        return view('home', ['tours' => Tour::query()->where('is_active', true)->orderByDesc('is_featured')->get()]);
    }
}
