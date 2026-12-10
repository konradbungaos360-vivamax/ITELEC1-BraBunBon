<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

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
        // Retrieve available categories.
        $categories = Category::orderBy('name')
            ->get(['id', 'name']);

        // Retrieve the category and reservation count.
        $accommodation->load('category');
        $accommodation->loadCount('reservations');

        // Calculate currently allocated spaces.
        $allocatedSpaces =
            $accommodation->capacity -
            $accommodation->vacancies;

        return view('admin.accommodations.edit', compact(
            'accommodation',
            'categories',
            'allocatedSpaces'
        ));
    }


    // Update an accommodation.
    public function update(
        Request $request,
        Accommodation $accommodation
    ) {
        // Validate updated accommodation information.
        $validated = $request->validate([

            'name' => [
                'bail',
                'required',
                'string',
                'max:150',
                Rule::unique('accommodations', 'name')
                    ->ignore($accommodation->id),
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

        try {

            DB::transaction(function () use (
                $validated,
                $accommodation
            ) {

                // Lock the latest accommodation record.
                $lockedAccommodation = Accommodation::query()
                    ->whereKey($accommodation->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Verify existing inventory consistency.
                if (
                    $lockedAccommodation->vacancies < 0 ||
                    $lockedAccommodation->vacancies >
                        $lockedAccommodation->capacity ||
                    $lockedAccommodation->capacity < 1
                ) {
                    throw ValidationException::withMessages([
                        'capacity' =>
                            'Existing accommodation capacity or vacancies are inconsistent.',
                    ]);
                }

                // Calculate currently allocated spaces.
                $allocatedSpaces =
                    $lockedAccommodation->capacity -
                    $lockedAccommodation->vacancies;

                $newCapacity = (int) $validated['capacity'];

                // Prevent capacity from becoming smaller
                // than the number of allocated spaces.
                if ($newCapacity < $allocatedSpaces) {

                    throw ValidationException::withMessages([
                        'capacity' =>
                            'Capacity cannot be lower than the number of allocated spaces (' .
                            $allocatedSpaces . ').',
                    ]);

                }

                // Protect the category of accommodations
                // that already have reservation history.
                if (
                    (int) $validated['category_id'] !==
                        (int) $lockedAccommodation->category_id &&
                    $lockedAccommodation->reservations()->exists()
                ) {

                    throw ValidationException::withMessages([
                        'category_id' =>
                            'The category cannot be changed because this accommodation has reservation history.',
                    ]);

                }

                // Recalculate available vacancies.
                $newVacancies =
                    $newCapacity - $allocatedSpaces;

                // Update accommodation information.
                $updated = $lockedAccommodation->update([

                    'name' =>
                        $validated['name'],

                    'category_id' =>
                        $validated['category_id'],

                    'description' =>
                        $validated['description'],

                    'rental_rate' =>
                        $validated['rental_rate'],

                    'capacity' =>
                        $newCapacity,

                    'vacancies' =>
                        $newVacancies,

                ]);

                if (!$updated) {

                    throw new RuntimeException(
                        'Accommodation update failed.'
                    );

                }

            });

        } catch (ValidationException $exception) {

            // Allow Laravel to display validation errors
            // and preserve previously entered information.
            throw $exception;

        } catch (Throwable $exception) {

            report($exception);

            return redirect()
                ->route(
                    'admin.accommodations.edit',
                    $accommodation
                )
                ->withInput($validated)
                ->with(
                    'error',
                    'Unable to update the accommodation. Please try again.'
                );

        }

        // Redirect with a success flash notification.
        return redirect()
            ->route('admin.accommodations.index')
            ->with(
                'success',
                'Accommodation updated successfully.'
            );
    }


    // Delete an accommodation.
    public function destroy(Accommodation $accommodation)
    {
        try {

            DB::transaction(function () use ($accommodation) {

                // Lock the accommodation record.
                $lockedAccommodation = Accommodation::query()
                    ->whereKey($accommodation->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Protect existing reservation history.
                if ($lockedAccommodation->reservations()->exists()) {

                    throw ValidationException::withMessages([
                        'accommodation' =>
                            'This accommodation cannot be deleted because it has existing reservation records.',
                    ]);

                }

                // Prevent deletion when allocated spaces exist
                // or inventory information is inconsistent.
                if (
                    $lockedAccommodation->capacity < 1 ||
                    $lockedAccommodation->vacancies !==
                        $lockedAccommodation->capacity
                ) {

                    throw ValidationException::withMessages([
                        'accommodation' =>
                            'This accommodation cannot be deleted because its capacity and vacancies are inconsistent or spaces are still allocated.',
                    ]);

                }

                // Delete the eligible accommodation.
                if (!$lockedAccommodation->delete()) {

                    throw new RuntimeException(
                        'Accommodation deletion failed.'
                    );

                }

            });

        } catch (ValidationException $exception) {

            return redirect()
                ->route('admin.accommodations.index')
                ->with(
                    'error',
                    $exception->errors()['accommodation'][0]
                        ?? 'This accommodation cannot be deleted.'
                );

        } catch (Throwable $exception) {

            report($exception);

            return redirect()
                ->route('admin.accommodations.index')
                ->with(
                    'error',
                    'Unable to delete the accommodation. Please try again.'
                );

        }

    // Redirect with a success flash notification.
    return redirect()
        ->route('admin.accommodations.index')
        ->with(
            'success',
            'Accommodation deleted successfully.'
        );
}

}
