@extends('layouts.app')

@section('title', 'Track Reservation')

@section('content')

    <!-- Tracking Introduction -->
    <section class="reservation-hero">
        <div class="container">

            <div class="reservation-banner">

                <span class="eyebrow">
                    Stay Informed
                </span>

                <h1>Track Your Reservation</h1>

                <p>
                    Check the current status of your
                    accommodation reservation request.
                </p>

            </div>

        </div>
    </section>

    <!-- Tracking Form -->
    <section class="section">
        <div class="container tracking-container">

            <div class="card reservation-form-card">

                <h2>Find Your Reservation</h2>

                <p class="contact-form-description">
                    Enter your reservation reference number below.
                </p>

                @if (session()->has('last_reservation_reference'))

                    <div class="remembered-reference" role="status">

                        Your latest reservation reference
                        has been remembered.

                    </div>

                @endif

                <form method="POST"
                      action="{{ route('reservations.lookup') }}"
                      class="contact-form tracking-form">

                    @csrf

                    <div class="contact-field">

                        <label for="reference_no">

                            Reservation Reference Number

                            <span class="required-mark">*</span>

                        </label>

                        <input type="text"
                               id="reference_no"
                               name="reference_no"
                               value="{{ old('reference_no', session('last_reservation_reference')) }}"
                               placeholder="BBB-XXXXXXXXXXXXXXXXXXXX"
                               maxlength="50"
                               autocomplete="off"
                               spellcheck="false"
                               class="reference-input @error('reference_no') input-error @enderror"
                               required>

                        <small class="reservation-field-note">

                            Enter the reference number provided
                            after submitting your reservation.

                        </small>

                        @error('reference_no')

                            <small class="contact-error">
                                {{ $message }}
                            </small>

                        @enderror

                    </div>

                    <button type="submit"
                            class="btn btn-primary reservation-submit">

                        Track Reservation

                    </button>

                    <a href="{{ route('accommodations.index') }}"
                       class="btn btn-outline reservation-back">

                        Browse Accommodations

                    </a>

                </form>

            </div>

            <div class="reservation-notice">

                <h3>Need Help?</h3>

                <p>
                    If you have lost your reservation reference,
                    please contact the boarding house for assistance.
                </p>

                <a href="{{ route('contact.create') }}"
                   class="btn btn-outline">

                    Contact Us

                </a>

            </div>

        </div>
    </section>

@endsection