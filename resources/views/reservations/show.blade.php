@extends('layouts.app')

@section('title', 'Reservation Status')

@section('content')

    @php

        $statusClass = match ($reservation->status) {
            'Pending' => 'pending',
            'Approved' => 'approved',
            'Rejected' => 'rejected',
            'Completed' => 'completed',
            'Cancelled' => 'cancelled',
            default => 'unknown',
        };

        $statusMessage = match ($reservation->status) {
            'Pending' =>
                'Your request is awaiting approval from the boarding house owner. This is not yet a confirmed booking.',

            'Approved' =>
                'Your reservation request has been approved.',

            'Rejected' =>
                'Your reservation request was not approved.',

            'Completed' =>
                'Your reservation has been completed.',

            'Cancelled' =>
                'Your reservation has been cancelled.',

            default =>
                'Please contact the boarding house for more information.',
        };

    @endphp

    <!-- Status Introduction -->
    <section class="reservation-hero">
        <div class="container">

            <div class="reservation-banner">

                <span class="eyebrow">
                    Your Student Home
                </span>

                <h1>Reservation Status</h1>

                <p>
                    View your reservation information
                    and current request status.
                </p>

            </div>

        </div>
    </section>

    <section class="section">
        <div class="container reservation-container">

            <div class="card reservation-status-card">

                <!-- Status Header -->
                <div class="reservation-status-heading">

                    <h2>Reservation Details</h2>

                    <span class="reservation-status-badge status-{{ $statusClass }}">

                        {{ $reservation->status }}

                    </span>

                </div>

                <!-- Reference Number -->
                <div class="reservation-reference-panel">

                    <span class="eyebrow">
                        Reservation Reference Number
                    </span>

                    <strong class="reservation-reference-number">

                        {{ $reservation->reference_no }}

                    </strong>

                    <p class="reservation-field-note">
                        Keep this reference number private
                        for future reservation tracking.
                    </p>

                </div>

                <!-- Request Information -->
                <div class="reservation-details-section">

                    <h3>Request Information</h3>

                    <dl class="reservation-details-list">

                        <div>
                            <dt>Student</dt>
                            <dd>{{ $studentLabel }}</dd>
                        </div>

                        <div>
                            <dt>Preferred Move-in Date</dt>
                            <dd>
                                {{ \Illuminate\Support\Carbon::parse($reservation->move_in_date)->format('F j, Y') }}
                            </dd>
                        </div>

                        <div>
                            <dt>Date Submitted</dt>
                            <dd>
                                {{ $reservation->created_at->format('F j, Y') }}
                            </dd>
                        </div>

                        <div>
                            <dt>Reserved Spaces</dt>
                            <dd>1</dd>
                        </div>

                        <div>
                            <dt>Reservation Status</dt>
                            <dd>{{ $reservation->status }}</dd>
                        </div>

                    </dl>

                </div>

                <!-- Related Accommodation -->
                <div class="reservation-details-section">

                    <h3>Accommodation Information</h3>

                    <dl class="reservation-details-list">

                        <div>
                            <dt>Accommodation</dt>
                            <dd>
                                {{ $reservation->accommodation->name }}
                            </dd>
                        </div>

                        <div>
                            <dt>Category</dt>
                            <dd>
                                {{ $reservation->accommodation->category->name }}
                            </dd>
                        </div>

                        <div>
                            <dt>Current Monthly Rental Rate</dt>
                            <dd>
                                ₱{{ number_format(
                                    $reservation->accommodation->rental_rate,
                                    2
                                ) }}
                            </dd>
                        </div>

                        <div>
                            <dt>Rental Unit</dt>
                            <dd>

                                @if ($reservation->accommodation->category->name === 'Shared Bed Space')

                                    Per bed space

                                @else

                                    Per room

                                @endif

                            </dd>
                        </div>

                        <div>
                            <dt>Location</dt>
                            <dd>Mandaue City, Cebu</dd>
                        </div>

                    </dl>

                </div>

                <!-- Status Explanation -->
                <div class="reservation-status-message status-{{ $statusClass }}">

                    <h3>{{ $reservation->status }}</h3>

                    <p>{{ $statusMessage }}</p>

                </div>

                <!-- Actions -->
                <div class="reservation-status-actions">

                    <a href="{{ route('accommodations.index') }}"
                       class="btn btn-primary">

                        Browse Accommodations

                    </a>

                    <a href="{{ route('reservations.track') }}"
                       class="btn btn-outline">

                        Track Another Reservation

                    </a>

                </div>

            </div>

        </div>
    </section>

@endsection