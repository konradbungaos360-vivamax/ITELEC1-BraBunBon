@extends('layouts.app')

@section('title', 'Track Reservation')

@section('content')

    <section class="section">
        <div class="container">

            <h1 class="section-title">
                Track Your Reservation
            </h1>

            <div class="card">

                @if (session()->has('last_reservation_reference'))

                    <div class="alert alert-success"
                         role="status">

                        Your latest reservation reference
                        has been remembered.

                    </div>

                    <p>Latest Reservation Reference:</p>

                    <strong>
                        {{ session('last_reservation_reference') }}
                    </strong>

                @else

                    <p>
                        No reservation reference has been
                        remembered in this browser session.
                    </p>

                @endif

                <p>
                    The complete reservation tracking form
                    will be implemented in the next step.
                </p>

                <a href="{{ route('accommodations.index') }}"
                   class="btn btn-primary">

                    Browse Accommodations

                </a>

            </div>

        </div>
    </section>

@endsection