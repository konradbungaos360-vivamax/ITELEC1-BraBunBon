@extends('layouts.app')

@section('title', $title)

@section('content')

<div style="max-width: 900px; margin: 40px auto;
            padding: 25px;">

    <h1 style="color: #244C3D;">
        {{ $title }}
    </h1>

    <p>{{ $description }}</p>

    <p>
        Signed in as:
        <strong>{{ auth()->user()->name }}</strong>
    </p>

    <hr>

    <nav style="display: flex; flex-wrap: wrap;
                gap: 20px; margin: 20px 0;">

        <a href="{{ route('admin.dashboard') }}">
            Dashboard
        </a>

        <a href="{{ route('admin.accommodations.index') }}">
            Manage Accommodations
        </a>

        <a href="{{ route('admin.reservations.index') }}">
            Manage Reservations
        </a>

        <a href="{{ url('/') }}">
            Public Website
        </a>

    </nav>

    <form method="POST"
          action="{{ route('admin.logout') }}">

        @csrf

        <button type="submit"
                style="padding: 10px 20px;
                       background: #244C3D;
                       color: white;
                       border: none;
                       border-radius: 6px;">
            Sign Out
        </button>

    </form>

</div>

@endsection
