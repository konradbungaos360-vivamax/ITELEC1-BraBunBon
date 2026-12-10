@extends('layouts.app')

@section('title', 'Administrator Login')

@section('content')

<div style="max-width: 450px; margin: 50px auto;
            padding: 25px; background: white;
            border-radius: 12px;">

    <h1 style="color: #244C3D;">
        Administrator Login
    </h1>

    <p>Sign in to manage BraBunBon Boarding House.</p>

    @if ($errors->any())
        <div style="color: #B91C1C; margin-bottom: 15px;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.login.store') }}">

        @csrf

        <div style="margin-bottom: 15px;">
            <label for="email">Email address</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="username"
                required
                style="width: 100%; padding: 10px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                required
                style="width: 100%; padding: 10px;">
        </div>

        <button type="submit"
                style="width: 100%; padding: 12px;
                       background: #244C3D; color: white;
                       border: none; border-radius: 6px;">
            Sign In
        </button>

    </form>

    <p style="margin-top: 20px;">
        <a href="{{ url('/') }}">Return to public website</a>
    </p>

</div>

@endsection
