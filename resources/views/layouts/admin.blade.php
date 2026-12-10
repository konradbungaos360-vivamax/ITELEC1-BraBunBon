
@extends('layouts.app')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('css/admin.css') }}">
@endpush

@section('content')

<div class="admin-ui">

    @include('components.admin-header')

    <div class="admin-shell">

        @include('components.admin-sidebar')

        <section class="admin-main">

            <div class="admin-page-heading">
                <h1>@yield('admin-heading', 'Administration')</h1>

                <p>
                    @yield('admin-description',
                        'Manage BraBunBon Boarding House.')
                </p>
            </div>

            @yield('admin-content')

        </section>

    </div>

</div>

@endsection
