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
        $categories = Category::orderBy('name')
            ->get(['id', 'name']);

        return view('admin.accommodations.create', [
            'categories' => $categories,
            'accommodation' => null,
        ]);
    }


    // Save a new accommodation.
    public function store(Request $request)
    {
        // Validate accommodation information.
        $validated = $request->validate([

            'name' => [
                'bail',
                'required',
                'string',
                'max:150',
                'unique:accommodations,name',
            ],

            'category_id' => [
                'bail',
                'required',
                'integer',
                'exists:categories,id',
            ],

            'description' => [
                'bail',
                'required',
                'string',
                'max:1000',
            ],

            'rental_rate' => [
                'bail',
                'required',
                'numeric',
                'decimal:0,2',
                'min:0.01',
                'max:99999999.99',
            ],

            'capacity' => [
                'bail',
                'required',
                'integer',
                'min:1',
                'max:1000',
            ],

        ], [

            'name.required' =>
                'Please enter the accommodation name.',

            'name.max' =>
                'The accommodation name must not exceed 150 characters.',

            'name.unique' =>
                'An accommodation with this name already exists.',

            'category_id.required' =>
                'Please select an accommodation category.',

            'category_id.exists' =>
                'Please select a valid accommodation category.',

            'description.required' =>
                'Please enter an accommodation description.',

            'description.max' =>
                'The accommodation description is too long.',

            'rental_rate.required' =>
                'Please enter the monthly rental rate.',

            'rental_rate.numeric' =>
                'The monthly rental rate must be a valid number.',

            'rental_rate.decimal' =>
                'The monthly rental rate must have at most two decimal places.',

            'rental_rate.min' =>
                'The monthly rental rate must be greater than zero.',

            'rental_rate.max' =>
                'The monthly rental rate exceeds the allowed amount.',

            'capacity.required' =>
                'Please enter the accommodation capacity.',

            'capacity.integer' =>
                'The accommodation capacity must be a whole number.',

            'capacity.min' =>
                'The accommodation capacity must be at least one.',

            'capacity.max' =>
                'The accommodation capacity must not exceed 1000.',

        ]);

        // Create the accommodation.
        Accommodation::create([
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'description' => $validated['description'],
            'rental_rate' => $validated['rental_rate'],
            'capacity' => $validated['capacity'],

            // All spaces are initially available.
            'vacancies' => $validated['capacity'],
        ]);

        // Redirect with a success notification.
        return redirect()
            ->route('admin.accommodations.index')
            ->with(
                'success',
                'Accommodation created successfully.'
            );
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
