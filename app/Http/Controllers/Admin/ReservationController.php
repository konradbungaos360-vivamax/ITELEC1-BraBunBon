<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    // Display reservation requests.
    public function index()
    {
        return view('admin.foundation', [
            'title' => 'Manage Reservations',
            'description' =>
                'Reservation management foundation.',
        ]);
    }

    // Display a specific reservation.
    public function show(Reservation $reservation)
    {
        return view('admin.foundation', [
            'title' => 'Reservation Details',
            'description' =>
                'Reservation details will be implemented in Step 5.11.',
        ]);
    }

    // Update a reservation status.
    public function updateStatus(
        Request $request,
        Reservation $reservation
    ) {
        abort(501, 'Status updates are not yet implemented.');
    }
}
