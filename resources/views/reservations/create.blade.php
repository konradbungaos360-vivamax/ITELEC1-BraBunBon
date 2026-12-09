@extends('layouts.app')

@section('title', 'Request Reservation')

@section('content')

    <section class="section">
        <div class="container">

            <h1 class="section-title">
                Request a Reservation
            </h1>

            <div class="card">

                <h2>{{ $accommodation->name }}</h2>

                <p>
                    Category:
                    {{ $accommodation->category->name }}
                </p>

                <p>
                    Monthly Rental Rate:
                    ₱{{ number_format($accommodation->rental_rate, 2) }}
                </p>

                <p>
                    Capacity:
                    {{ $accommodation->capacity }}
                </p>

                <p>
                    Available Spaces:
                    {{ $accommodation->vacancies }}
                </p>

                <p>
                    The reservation form will be implemented
                    in the next development step.
                </p>

                <a href="{{ route('accommodations.index') }}"
                   class="btn btn-outline">
                    Back to Accommodations
                </a>

            </div>

        </div>
    </section>

@endsection