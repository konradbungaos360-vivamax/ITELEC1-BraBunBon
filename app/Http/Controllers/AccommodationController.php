<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Category;

class AccommodationController extends Controller
{
    public function index()
    {
        $accommodations = Accommodation::with('category')
            ->orderBy('name')
            ->get();

        $categories = Category::orderBy('name')->get();

        return view('pages.accommodations', compact(
            'accommodations',
            'categories'
        ));
    }
}