@extends('layouts.app')

@section('title', 'Request Reservation')

@section('content')

    <!-- Reservation Introduction -->
    <section class="reservation-hero">
        <div class="container">

            <div class="reservation-banner">

                <span class="eyebrow">
                    Find Your Student Home
                </span>

                <h1>Request a Reservation</h1>

                <p>
                    Complete the information below to request
                    your preferred student accommodation.
                </p>

            </div>

        </div>
    </section>

    <section class="section">
        <div class="container reservation-container">

            <!-- Selected Accommodation -->
            <div class="card reservation-summary">

                <span class="eyebrow">
                    Selected Accommodation
                </span>

                <div class="reservation-summary-content">

                    <div class="reservation-room-icon">

                        <svg viewBox="0 0 80 60"
                             aria-hidden="true">

                            <path d="M8 12 V52 M72 25 V52
                                     M8 44 H72
                                     M8 25 H72 V44
                                     M8 18 H28 V25"
                                  stroke="currentColor"
                                  stroke-width="4"
                                  fill="none"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>

                        </svg>

                    </div>

                    <div class="reservation-room-information">

                        <span class="category-label">
                            {{ $accommodation->category->name }}
                        </span>

                        <h2>{{ $accommodation->name }}</h2>

                        <p>
                            Capacity:
                            {{ $accommodation->capacity }}
                            {{ $accommodation->capacity == 1
                                ? 'person' : 'people' }}
                        </p>

                        <p class="room-availability">

                            {{ $accommodation->vacancies }}

                            available

                            {{ $accommodation->vacancies == 1
                                ? 'space' : 'spaces' }}

                        </p>

                    </div>

                    <div class="reservation-rate">

                        <div class="room-price">

                            ₱{{ number_format(
                                $accommodation->rental_rate, 2
                            ) }}

                        </div>

                        <p class="rental-unit">

                            @if ($accommodation->category->name === 'Shared Bed Space')
                                Per bed space / month
                            @else
                                Per room / month
                            @endif

                        </p>

                    </div>

                </div>

            </div>

            <!-- Reservation Form -->
            <div class="card reservation-form-card">

                <h2>Student Information</h2>

                <p class="contact-form-description">
                    Please complete all required fields.
                </p>

                <form method="POST"
                      action="{{ route('reservations.store', $accommodation) }}"
                      class="contact-form reservation-form">

                    @csrf

                    @error('accommodation')
                        <div class="alert alert-error" role="alert">
                            {{ $message }}
                        </div>
                    @enderror

                    <!-- Student Name -->
                    <div class="contact-field">

                        <label for="student_name">
                            Full Name
                            <span class="required-mark">*</span>
                        </label>

                        <input type="text"
                               id="student_name"
                               name="student_name"
                               value="{{ old('student_name') }}"
                               placeholder="Enter your full name"
                               maxlength="150"
                               autocomplete="name"
                               class="@error('student_name') input-error @enderror"
                               required>

                        @error('student_name')
                            <small class="contact-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <!-- Email Address -->
                    <div class="contact-field">

                        <label for="email">
                            Email Address
                            <span class="required-mark">*</span>
                        </label>

                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="Enter your email address"
                               maxlength="255"
                               autocomplete="email"
                               class="@error('email') input-error @enderror"
                               required>

                        @error('email')
                            <small class="contact-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <!-- Contact Number -->
                    <div class="contact-field">

                        <label for="contact_number">
                            Contact Number
                            <span class="required-mark">*</span>
                        </label>

                        <input type="tel"
                               id="contact_number"
                               name="contact_number"
                               value="{{ old('contact_number') }}"
                               placeholder="09XXXXXXXXX"
                               maxlength="13"
                               pattern="(09[0-9]{9}|\+639[0-9]{9})"
                               autocomplete="tel"
                               class="@error('contact_number') input-error @enderror"
                               required>

                        <small class="reservation-field-note">
                            Accepted formats: 09123456789
                            or +639123456789.
                        </small>

                        @error('contact_number')
                            <small class="contact-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <!-- Preferred Move-in Date -->
                    <div class="contact-field">

                        <label for="move_in_date">
                            Preferred Move-in Date
                            <span class="required-mark">*</span>
                        </label>

                        <input type="date"
                               id="move_in_date"
                               name="move_in_date"
                               value="{{ old('move_in_date') }}"
                               min="{{ now('Asia/Manila')->toDateString() }}"
                               class="@error('move_in_date') input-error @enderror"
                               required>

                        <small class="reservation-field-note">
                            Select today or a future date.
                        </small>

                        @error('move_in_date')
                            <small class="contact-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <!-- Reservation Notice -->
                    <div class="reservation-notice">

                        <h3>Before You Submit</h3>

                        <p>
                            Your reservation request will hold
                            one available space while awaiting
                            approval from the boarding house owner.
                        </p>

                        <p>
                            Submitting a request does not mean
                            that your reservation has already
                            been approved.
                        </p>

                    </div>

                    <p class="contact-form-note">
                        Your personal information will only
                        be used to process your accommodation
                        reservation request.
                    </p>

                    <!-- Submit Button -->
                    <button type="submit"
                            class="btn btn-primary reservation-submit"
                            disabled>

                        Submit Reservation Request

                    </button>

                    <small class="reservation-field-note">
                        Reservation submission will be enabled
                        after backend integration.
                    </small>

                    <a href="{{ route('accommodations.index') }}"
                       class="btn btn-outline reservation-back">

                        Back to Accommodations

                    </a>

                </form>

            </div>

        </div>
    </section>

@endsection