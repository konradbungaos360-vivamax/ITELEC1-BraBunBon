@extends('layouts.app')

@section('title', 'Track Reservation')

@section('content')

    <section class="section">
        <div class="container">

            <h1 class="section-title">
                Track Your Reservation
            </h1>

            <div class="card">

                <p>
                    Reservation tracking will be implemented
                    in a succeeding development step.
                </p>

                <a href="{{ route('accommodations.index') }}"
                   class="btn btn-primary">
                    Browse Accommodations
                </a>

            </div>

        </div>
    </section>

@endsection