<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Student accommodation in Mandaue City. Browse private rooms and shared bed spaces at BraBunBon Boarding House.">

    <title>@yield('title', 'Home') | BraBunBon Boarding House</title>

    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">

    @stack('styles')
</head>

<body>

    <a href="#main-content" class="skip-link">
        Skip to main content
    </a>

    @include('components.header')

    @include('components.navigation')

    <main id="main-content" class="main-content">

        @if (session('success'))
        <div class="container flash-container">
                <div class="alert alert-success" role="status">
                    {{ session('success') }}
                </div>
            </div>
        @endif
       
        @if (session('error'))
        <div class="container flash-container">
            <div class="alert alert-error" role="alert">
                {{ session('error') }}
               </div>
            </div>
        @endif

        @yield('content')

    </main>

    @include('components.footer')

    @stack('scripts')

</body>
</html>