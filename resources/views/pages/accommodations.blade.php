@extends('layouts.app')

@section('title', 'Accommodations')

@section('content')
    <section class="section">
        <div class="container">
            <h1>Accommodations</h1>

            <p>Total accommodation records:
                {{ $accommodations->count() }}
            </p>

            @foreach ($accommodations as $accommodation)
                <p>{{ $accommodation->name }}</p>
            @endforeach
        </div>
    </section>
@endsection