
@extends('layouts.admin')

@section('title', 'Reservation Details')

@section('admin-heading', 'Reservation Details')

@section('admin-description',
    'Review student information, accommodation details and reservation status.')

@section('admin-content')

<div class="admin-back-navigation">

    <a href="{{ route('admin.reservations.index') }}"
       class="admin-btn admin-btn-outline">

        ← Back to Reservations

    </a>

</div>

{{-- RESERVATION SUMMARY --}}

<section class="admin-card">

    <div class="admin-card-heading">

        <div>

            <h2>Reservation Summary</h2>

            <p>Student accommodation request details.</p>

        </div>

        <span class="admin-status
            status-{{ strtolower($reservation->status) }}">

            {{ $reservation->status }}

        </span>

    </div>

    <div class="admin-reference-box">

        <small>Reservation Reference Number</small>

        <strong>

            {{ $reservation->reference_no }}

        </strong>

    </div>

    <div class="admin-detail-grid">

        <div class="admin-detail-item">

            <small>Student Name</small>

            <strong>{{ $reservation->student_name }}</strong>

        </div>

        <div class="admin-detail-item">

            <small>Email Address</small>

            <strong>{{ $reservation->email }}</strong>

        </div>

        <div class="admin-detail-item">

            <small>Contact Number</small>

            <strong>{{ $reservation->contact_number }}</strong>

        </div>

        <div class="admin-detail-item">

            <small>Preferred Move-in Date</small>

            <strong>

                {{ \Illuminate\Support\Carbon::parse(
                    $reservation->move_in_date
                )->format('F d, Y') }}

            </strong>

        </div>

        <div class="admin-detail-item">

            <small>Date Submitted</small>

            <strong>

                {{ $reservation->created_at?->format('F d, Y')
                    ?? 'Not recorded' }}

            </strong>

        </div>

        <div class="admin-detail-item">

            <small>Last Updated</small>

            <strong>

                {{ $reservation->updated_at?->format('F d, Y')
                    ?? 'Not recorded' }}

            </strong>

        </div>

        <div class="admin-detail-item">

            <small>Requested Spaces</small>

            <strong>1</strong>

        </div>

    </div>

</section>

{{-- ACCOMMODATION INFORMATION --}}

<section class="admin-card">

    <div class="admin-card-heading">

        <div>

            <h2>Accommodation Information</h2>

            <p>Current information about the requested accommodation.</p>

        </div>

    </div>

    @if ($reservation->accommodation)

        <div class="admin-detail-grid">

            <div class="admin-detail-item">

                <small>Accommodation Name</small>

                <strong>

                    {{ $reservation->accommodation->name }}

                </strong>

            </div>

            <div class="admin-detail-item">

                <small>Category</small>

                <strong>

                    {{ $reservation->accommodation->category?->name
                        ?? 'Uncategorized' }}

                </strong>

            </div>

            <div class="admin-detail-item">

                <small>Current Monthly Rental Rate</small>

                <strong>

                    ₱{{ number_format(
                        $reservation->accommodation->rental_rate,
                        2
                    ) }}

                </strong>

            </div>

            <div class="admin-detail-item">

                <small>Current Capacity</small>

                <strong>

                    {{ $reservation->accommodation->capacity }}

                </strong>

            </div>

            <div class="admin-detail-item">

                <small>Current Vacancies</small>

                <strong>

                    {{ $reservation->accommodation->vacancies }}

                </strong>

            </div>

            <div class="admin-detail-item">

                <small>Allocated Spaces</small>

                <strong>

                    {{ $reservation->accommodation->capacity -
                       $reservation->accommodation->vacancies }}

                </strong>

            </div>

        </div>

        <div class="admin-description-box">

            <small>Accommodation Description</small>

            <p>

                {{ $reservation->accommodation->description }}

            </p>

        </div>

        <a href="{{ route(
            'admin.accommodations.edit',
            $reservation->accommodation
        ) }}"
           class="admin-btn admin-btn-outline">

            View Accommodation

        </a>

    @else

        <p>
            The related accommodation is unavailable.
        </p>

    @endif

</section>

{{-- RESERVATION STATUS MANAGEMENT --}}

<section class="admin-card admin-form-card">

    <div class="admin-form-heading">

        <h2>Update Reservation Status</h2>

        <p>
            Manage the current reservation request.
        </p>

    </div>

    <div class="admin-current-status">

        <strong>Current Status</strong>

        <span class="admin-status
            status-{{ strtolower($reservation->status) }}">

            {{ $reservation->status }}

        </span>

    </div>

    @if (count($allowedStatuses) > 0)

        <form
            method="POST"
            action="{{ route(
                'admin.reservations.update-status',
                $reservation
            ) }}"
            class="admin-management-form">

            @csrf

            @method('PATCH')

            <div class="admin-form-group">

                <label for="status">

                    New Reservation Status

                    <span class="admin-required">*</span>

                </label>

                <select
                    id="status"
                    name="status"
                    required
                    class="admin-input
                        @error('status') invalid @enderror">

                    <option value="">
                        Select a new status
                    </option>

                    @foreach ($allowedStatuses as $option)

                        <option
                            value="{{ $option }}"
                            @selected(old('status') === $option)>

                            {{ $option }}

                        </option>

                    @endforeach

                </select>

                @error('status')

                    <small class="admin-field-error">
                        {{ $message }}
                    </small>

                @enderror

            </div>

            <div class="admin-form-notice">

                <strong>Reservation Management Rules</strong>

                <p>
                    Approving a pending reservation retains
                    its allocated space.
                </p>

                <p>
                    Rejecting or cancelling an eligible
                    reservation restores one vacancy.
                </p>

                <p>
                    Completing an approved reservation
                    retains its allocated space.
                </p>

            </div>

            {{-- TEMPORARY DEVELOPMENT NOTICE --}}

            <div class="admin-edit-warning">

                <strong>Status Updates Coming Next</strong>

                <p>
                    Status-changing transactions will be
                    enabled during the next implementation step.
                </p>

            </div>

            <div class="admin-form-actions">

                <button
                    type="submit"
                    class="admin-btn"
                    disabled>

                    Update Status

                </button>

                <a href="{{ route('admin.reservations.index') }}"
                   class="admin-btn admin-btn-outline">

                    Cancel

                </a>

            </div>

        </form>

    @else

        <div class="admin-form-notice">

            <strong>Final Reservation Status</strong>

            <p>
                This reservation has reached its final status.
                Further status changes are not allowed.
            </p>

        </div>

    @endif

</section>

@endsection
