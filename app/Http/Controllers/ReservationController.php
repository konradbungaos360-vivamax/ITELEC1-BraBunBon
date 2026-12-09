<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;
use App\Models\Accommodation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
        private function newReferenceNumber(): string
    {
        return 'BBB-' . strtoupper(bin2hex(random_bytes(10)));
    }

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
    // Get today's date using Philippine local time
    $today = now('Asia/Manila')->toDateString();

    // Validate submitted reservation information
    $validated = $request->validate([

        'student_name' => [
            'bail',
            'required',
            'string',
            'max:150',
        ],

        'email' => [
            'bail',
            'required',
            'string',
            'email',
            'max:255',
        ],

        'contact_number' => [
            'bail',
            'required',
            'string',
            'max:20',
            'regex:/\A(?:09[0-9]{9}|\+639[0-9]{9})\z/',
        ],

        'move_in_date' => [
            'bail',
            'required',
            'date_format:Y-m-d',
            'after_or_equal:' . $today,
        ],

        ], [

        // Student name validation messages
        'student_name.required' =>
            'Please enter your full name.',

        'student_name.string' =>
            'Your full name must be valid text.',

        'student_name.max' =>
            'Your full name must not exceed 150 characters.',

        // Email validation messages
        'email.required' =>
            'Please enter your email address.',

        'email.string' =>
            'Your email address must be valid text.',

        'email.email' =>
            'Please enter a valid email address.',

        'email.max' =>
            'Your email address must not exceed 255 characters.',

        // Contact number validation messages
        'contact_number.required' =>
            'Please enter your contact number.',

        'contact_number.string' =>
            'Please enter a valid contact number.',

        'contact_number.max' =>
            'Your contact number must not exceed 20 characters.',

        'contact_number.regex' =>
            'Please enter a valid Philippine mobile number, such as 09123456789 or +639123456789.',

        // Move-in date validation messages
        'move_in_date.required' =>
            'Please select your preferred move-in date.',

        'move_in_date.date_format' =>
            'Please enter a valid move-in date.',

        'move_in_date.after_or_equal' =>
            'Your move-in date must be today or a future date.',

    ]);

    // Save the reservation and update vacancies together
try {

    $reservation = DB::transaction(function () use (
        $validated,
        $accommodation
    ) {

        // Lock the selected accommodation record
        $lockedAccommodation = Accommodation::query()
            ->whereKey($accommodation->id)
            ->lockForUpdate()
            ->firstOrFail();

        // Check the latest vacancy count
        if ($lockedAccommodation->vacancies <= 0) {

            throw ValidationException::withMessages([
                'accommodation' =>
                    'This accommodation has no available spaces.',
            ]);

        } 

        // Create a new Pending reservation
        $reservation = $lockedAccommodation
            ->reservations()
            ->create([

                'reference_no' =>
                    $this->newReferenceNumber(),

                'student_name' =>
                    $validated['student_name'],

                'email' =>
                    $validated['email'],

                'contact_number' =>
                    $validated['contact_number'],

                'move_in_date' =>
                    $validated['move_in_date'],

                'status' => 'Pending',

            ]);

        // Ensure that the reservation was saved
        if (!$reservation->exists) {

            throw new RuntimeException(
                'Reservation creation failed.'
            );

        }

        // Hold one available space
        $updated = $lockedAccommodation
            ->decrement('vacancies');

        // Ensure that the vacancy update succeeded
        if ($updated !== 1) {

            throw new RuntimeException(
                'Vacancy update failed.'
            );

        }

        return $reservation;

    });

    } catch (ValidationException $exception) {

    // Handle accommodations that are no longer available
    return redirect()
        ->route('accommodations.index')
        ->with(
            'error',
            $exception->errors()['accommodation'][0]
                ?? 'The selected accommodation is unavailable.'
        );

} catch (Throwable $exception) {

    // Record technical details in Laravel's logs
    report($exception);

    // Return a user-friendly error without exposing details
    return redirect()
        ->route('reservations.create', $accommodation)
        ->withInput($validated)
        ->with(
            'error',
            'Unable to save your reservation. Please try again.'
        );

}

// Remember the latest successful reservation
$request->session()->put(
    'last_reservation_reference',
    $reservation->reference_no
);

// Redirect with a success flash notification
return redirect()
    ->route('reservations.show', [
        'reference' => $reservation->reference_no,
    ])
    ->with(
        'success',
        'Your reservation request has been submitted successfully. Please keep your reference number for tracking.'
    );
    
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