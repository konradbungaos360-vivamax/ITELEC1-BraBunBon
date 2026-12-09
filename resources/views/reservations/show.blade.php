@extends('layouts.app')

@section('title', 'Reservation Status')

@section('content')

    <section class="section">
        <div class="container">

            <h1 class="section-title">
                Reservation Status
            </h1>

            <div class="card">

                <h2>Reference Number</h2>

                <p>{{ $reference }}</p>

                <p>
                    This is a temporary testing page.
                    Reservation lookup and status details
                    have not yet been implemented.
                </p>

                <a href="{{ route('reservations.track') }}"
                   class="btn btn-primary">
                    Track Reservation
                </a>

            </div>

        </div>
    </section>

@endsection