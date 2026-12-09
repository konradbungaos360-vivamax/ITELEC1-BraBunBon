<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Category;
use Illuminate\Http\Request;

class AccommodationController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:150',
            'category' => 'nullable|integer|exists:categories,id',
        ]);

        $search = trim($validated['search'] ?? '');
        $category = $validated['category'] ?? '';

        $query = Accommodation::with('category');

        // Search by name or description
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Filter by category
        if ($category !== '') {
            $query->where('category_id', $category);
        }

        $accommodations = $query
            ->orderBy('name')
            ->get();

        $categories = Category::orderBy('name')->get();

        return view('pages.accommodations', compact(
            'accommodations',
            'categories',
            'search',
            'category'
        ));
    }
}