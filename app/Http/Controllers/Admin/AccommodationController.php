<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use Illuminate\Http\Request;

class AccommodationController extends Controller
{
    // Display the accommodation listing.
    public function index()
    {
        return view('admin.foundation', [
            'title' => 'Manage Accommodations',
            'description' =>
                'Accommodation management foundation.',
        ]);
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
