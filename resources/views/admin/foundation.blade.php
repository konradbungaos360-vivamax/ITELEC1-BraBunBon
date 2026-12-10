
@extends('layouts.admin')

@section('title', $title)

@section('admin-heading', $title)

@section('admin-description',
    'BraBunBon management system.')

@section('admin-content')

<section class="admin-card">

    <h2>{{ $title }}</h2>

    <p>{{ $description }}</p>

    <div class="admin-placeholder">

        <h3>Management Page</h3>

        <p>
            This section is currently being prepared
            for the next development step.
        </p>

        <a href="{{ route('admin.dashboard') }}"
           class="admin-btn">
            Return to Dashboard
        </a>

    </div>

</section>

@endsection
