<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AccommodationController extends Controller
{
    // Display the accommodation listing.    
    public function index(Request $request)
    {
        // Validate search and filter parameters.
        $validator = Validator::make($request->query(), [
            'search' => [
                'nullable',
                'string',
                'max:150',
            ],

            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],

            'availability' => [
                'nullable',
                'in:available,unavailable',
            ],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.accommodations.index')
                ->withErrors($validator);
        }

        $filters = $validator->validated();

        $search = trim($filters['search'] ?? '');
        $categoryId = $filters['category_id'] ?? null;
        $availability = $filters['availability'] ?? '';

        // Retrieve categories for the filter.
        $categories = Category::orderBy('name')
            ->get(['id', 'name']);

        // Retrieve accommodations and related records.
        $query = Accommodation::with('category')
            ->withCount('reservations');

        // Search by accommodation name.
        if ($search !== '') {
            $query->where(
                'name',
                'like',
                '%' . $search . '%'
            );
        }

        // Filter by category.
        if ($categoryId !== null) {
            $query->where('category_id', $categoryId);
        }

        // Filter by availability.
        if ($availability === 'available') {
            $query->where('vacancies', '>', 0);
        }

        if ($availability === 'unavailable') {
            $query->where('vacancies', '=', 0);
        }

        // Display ten records per page.
        $accommodations = $query
            ->orderBy('id')
            ->paginate(10)
            ->appends($filters);

        return view('admin.accommodations.index', compact(
            'accommodations',
            'categories',
            'search',
            'categoryId',
            'availability'
        ));
    }


    // Display the create form.
    public function create()
    {
        return view('admin.foundation', [
            'title' => 'Add Accommodation',
            'description' =>
                'Accommodation creation will be implemented in Step 5.8.',
        ]);
    }

    // Save a new accommodation.
    public function store(Request $request)
    {
        abort(501, 'Accommodation creation is not yet implemented.');
    }

    // Display the edit form.
    public function edit(Accommodation $accommodation)
    {
        return view('admin.foundation', [
            'title' => 'Edit Accommodation',
            'description' => $accommodation->name,
        ]);
    }

    // Update an accommodation.
    public function update(
        Request $request,
        Accommodation $accommodation
    ) {
        abort(501, 'Accommodation updating is not yet implemented.');
    }

    // Delete an accommodation.
    public function destroy(Accommodation $accommodation)
    {
        abort(501, 'Accommodation deletion is not yet implemented.');
    }
}
