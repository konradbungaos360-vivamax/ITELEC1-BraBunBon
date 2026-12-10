<header class="site-header">
    <div class="container header-content">

        <a href="{{ url('/') }}" class="brand">
            <div class="brand-logo">B</div>

            <div class="brand-information">
                <span class="brand-name">
                    BraBunBon Boarding House
                </span>

                <span class="brand-tagline">
                    Far From Home, Close to Matt Cogo
                </span>
            </div>
        </a>

<div class="public-header-actions">

        <div class="header-location">
            Mandaue City, Cebu
        </div>


            @unless (request()->routeIs('admin.*'))

                @if (auth()->check() && auth()->user()->is_admin)

                    <a href="{{ route('admin.dashboard') }}"
                    class="public-admin-link">

                        Admin Dashboard

                    </a>

                @else

                    <a href="{{ route('admin.login') }}"
                    class="public-admin-link">

                        Admin Login

                    </a>

                @endif

            @endunless

</div>


    </div>
</header>