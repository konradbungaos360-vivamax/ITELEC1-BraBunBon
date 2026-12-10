
@extends('layouts.app')

@section('title', 'Administrator Login')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('css/admin.css') }}">
@endpush

@section('content')

<div class="admin-login-page">

    <div class="admin-login-card">

        <div class="admin-login-brand">B</div>

        <h1>Administrator Login</h1>

        <p class="admin-login-description">
            Sign in to manage BraBunBon Boarding House.
        </p>

        <form method="POST"
              action="{{ route('admin.login.store') }}">

            @csrf

            <div class="admin-form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email address"
                    autocomplete="username"
                    required
                    class="admin-input
                        @error('email') invalid @enderror">

                @error('email')
                    <small class="admin-field-error">
                        {{ $message }}
                    </small>
                @enderror

            </div>

            <div class="admin-form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                    class="admin-input
                        @error('password') invalid @enderror">

                @error('password')
                    <small class="admin-field-error">
                        {{ $message }}
                    </small>
                @enderror

            </div>

            <button type="submit"
                    class="admin-btn admin-login-btn">
                Sign In
            </button>

        </form>

        <a href="{{ url('/') }}"
           class="admin-return-link">
            Return to Public Website
        </a>

    </div>

</div>

@endsection
