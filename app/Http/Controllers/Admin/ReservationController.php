<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    // Existing reservation statuses.
    private const STATUSES = [
        'Pending',
        'Approved',
        'Rejected',
        'Cancelled',
        'Completed',
    ];

    // Approved reservation status transitions.
    private const TRANSITIONS = [
        'Pending' => [
            'Approved',
            'Rejected',
            'Cancelled',
        ],

        'Approved' => [
            'Completed',
            'Cancelled',
        ],

        'Rejected' => [],
        'Cancelled' => [],
        'Completed' => [],
    ];

    // Display reservation requests.
    public function index(Request $request)
    {
        // Validate search and filter parameters.
        $validator = Validator::make(
            $request->query(),
            [
                'search' => [
                    'nullable',
                    'string',
                    'max:150',
                ],

                'status' => [
                    'nullable',
                    Rule::in(self::STATUSES),
                ],
            ]
        );

        if ($validator->fails()) {
            return redirect()
                ->route('admin.reservations.index')
                ->withErrors($validator);
        }

        $filters = $validator->validated();

        $search = trim($filters['search'] ?? '');
        $status = $filters['status'] ?? '';

        $statuses = self::STATUSES;

        // Retrieve reservation statistics.
        $totalReservations = Reservation::count();

        $pendingReservations = Reservation::where(
            'status',
            'Pending'
        )->count();

        $approvedReservations = Reservation::where(
            'status',
            'Approved'
        )->count();

        // Retrieve reservations and related accommodation data.
        $query = Reservation::with(
            'accommodation.category'
        );

        // Search by student name or reference number.
        if ($search !== '') {

            $query->where(function ($subquery) use ($search) {

                $subquery
                    ->where(
                        'student_name',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'reference_no',
                        'like',
                        '%' . $search . '%'
                    );

            });

        }

        // Filter reservations by status.
        if ($status !== '') {

            $query->where('status', $status);

        }

        // Display newest reservations first.
        $reservations = $query
            ->latest('id')
            ->paginate(10)
            ->appends($filters);

        return view('admin.reservations.index', compact(
            'reservations',
            'statuses',
            'search',
            'status',
            'totalReservations',
            'pendingReservations',
            'approvedReservations'
        ));
    }

    // Display an individual reservation.
    public function show(Reservation $reservation)
    {
        // Retrieve related accommodation information.
        $reservation->load('accommodation.category');

        // Identify allowed next statuses.
        $allowedStatuses =
            self::TRANSITIONS[$reservation->status] ?? [];

        return view('admin.reservations.show', compact(
            'reservation',
            'allowedStatuses'
        ));
    }

    // Update reservation status.
    public function updateStatus(
        Request $request,
        Reservation $reservation
    ) {
        abort(
            501,
            'Reservation status updates are not yet implemented.'
        );
    }
}
