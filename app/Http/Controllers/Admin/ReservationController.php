<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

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
        // Validate the submitted status.
        $validated = $request->validate([

            'status' => [
                'bail',
                'required',
                'string',
                Rule::in(self::STATUSES),
            ],

        ], [

            'status.required' =>
                'Please select a reservation status.',

            'status.in' =>
                'Please select a valid reservation status.',

        ]);

        $newStatus = $validated['status'];

        try {

            $result = DB::transaction(function () use (
                $reservation,
                $newStatus
            ) {

                // Lock the accommodation first.
                // This follows the existing M4 locking order.
                $lockedAccommodation = Accommodation::query()
                    ->whereKey($reservation->accommodation_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Lock the reservation after the accommodation.
                $lockedReservation = Reservation::query()
                    ->whereKey($reservation->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Verify that the reservation still belongs
                // to the locked accommodation.
                if (
                    (int) $lockedReservation->accommodation_id !==
                    (int) $lockedAccommodation->id
                ) {

                    throw ValidationException::withMessages([
                        'status' =>
                            'The related accommodation has changed. Please reload the reservation.',
                    ]);

                }

                $currentStatus = $lockedReservation->status;

                // Verify the existing reservation status.
                if (!in_array(
                    $currentStatus,
                    self::STATUSES,
                    true
                )) {

                    throw ValidationException::withMessages([
                        'status' =>
                            'The reservation has an invalid current status.',
                    ]);

                }

                // Prevent duplicate vacancy adjustments.
                // Repeating the current status changes nothing.
                if ($currentStatus === $newStatus) {

                    return 'unchanged';

                }

                // Retrieve allowed next statuses.
                $allowedStatuses =
                    self::TRANSITIONS[$currentStatus] ?? [];

                // Reject invalid status transitions.
                if (!in_array(
                    $newStatus,
                    $allowedStatuses,
                    true
                )) {

                    throw ValidationException::withMessages([
                        'status' =>
                            'Changing the reservation from ' .
                            $currentStatus . ' to ' .
                            $newStatus . ' is not allowed.',
                    ]);

                }

                // Retrieve the latest inventory information.
                $capacity =
                    (int) $lockedAccommodation->capacity;

                $vacancies =
                    (int) $lockedAccommodation->vacancies;

                // Verify inventory consistency.
                if (
                    $capacity < 1 ||
                    $vacancies < 0 ||
                    $vacancies > $capacity
                ) {

                    throw ValidationException::withMessages([
                        'status' =>
                            'Accommodation inventory is inconsistent. The reservation was not updated.',
                    ]);

                }

                // Pending and Approved reservations
                // must already have an allocated space.
                if (($capacity - $vacancies) < 1) {

                    throw ValidationException::withMessages([
                        'status' =>
                            'No allocated space could be identified for this reservation.',
                    ]);

                }

                // Determine whether the reservation
                // releases its previously allocated space.
                $restoreVacancy =

                    (
                        $currentStatus === 'Pending' &&
                        in_array(
                            $newStatus,
                            ['Rejected', 'Cancelled'],
                            true
                        )
                    )

                    ||

                    (
                        $currentStatus === 'Approved' &&
                        $newStatus === 'Cancelled'
                    );

                // Restore one vacancy when appropriate.
                if ($restoreVacancy) {

                    $newVacancies = $vacancies + 1;

                    // Prevent vacancies from exceeding capacity.
                    if ($newVacancies > $capacity) {

                        throw ValidationException::withMessages([
                            'status' =>
                                'Restoring the vacancy would exceed the accommodation capacity.',
                        ]);

                    }

                    $lockedAccommodation->vacancies =
                        $newVacancies;

                    if (!$lockedAccommodation->save()) {

                        throw new RuntimeException(
                            'Accommodation vacancy update failed.'
                        );

                    }

                }

                // Update the reservation status.
                $lockedReservation->status = $newStatus;

                if (!$lockedReservation->save()) {

                    throw new RuntimeException(
                        'Reservation status update failed.'
                    );

                }

                return $restoreVacancy
                    ? 'vacancy_restored'
                    : 'updated';

            });

        } catch (ValidationException $exception) {

            return redirect()
                ->route(
                    'admin.reservations.show',
                    $reservation
                )
                ->withErrors($exception->errors())
                ->withInput();

        } catch (Throwable $exception) {

            report($exception);

            return redirect()
                ->route(
                    'admin.reservations.show',
                    $reservation
                )
                ->withInput()
                ->with(
                    'error',
                    'Unable to update the reservation status. No changes were saved.'
                );

        }

        // Prepare the appropriate notification.
        $message = match ($result) {

            'unchanged' =>
                'The reservation already has the selected status. No changes were made.',

            'vacancy_restored' =>
                'Reservation status updated successfully. One vacancy has been restored.',

            default =>
                'Reservation status updated successfully.',

        };

        // Redirect after the transaction succeeds.
        return redirect()
            ->route(
                'admin.reservations.show',
                $reservation
            )
            ->with('success', $message);
    }

}
