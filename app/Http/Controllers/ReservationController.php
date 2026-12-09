<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    // Display the reservation request form
    public function create(Accommodation $accommodation)
    {
        $accommodation->load('category');

        if ($accommodation->vacancies <= 0) {
            return redirect()
                ->route('accommodations.index')
                ->with('error', 'This accommodation has no available spaces.');
        }

        return view('reservations.create', compact('accommodation'));
    }

    // Process the reservation request
    public function store(Request $request, Accommodation $accommodation)
    {
        // Reservation submission will be implemented
        // during Steps 4.8 to 4.10.

        abort(501, 'Reservation submission is not yet available.');
    }

    // Display the reservation tracking form
    public function track()
    {
        return view('reservations.track');
    }

    // Process a reservation reference lookup
    public function lookup(Request $request)
    {
        // Reference lookup will be implemented in Step 4.11.

        abort(501, 'Reservation tracking is not yet available.');
    }

    // Display the reservation status page
    public function show(string $reference)
    {
        // Actual reservation retrieval will be implemented
        // in Step 4.11.

        return view('reservations.show', compact('reference'));
    }
}