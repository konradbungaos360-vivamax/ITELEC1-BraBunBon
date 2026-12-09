<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;

class PageController extends Controller
{
    public function home()
    {
        $featuredAccommodations = Accommodation::with('category')
            ->where('vacancies', '>', 0)
            ->orderBy('id')
            ->take(3)
            ->get();

        return view('pages.home', compact('featuredAccommodations'));
    }

    public function about()
    {
        return view('pages.about');
    }
}