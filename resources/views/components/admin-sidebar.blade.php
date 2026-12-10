
<aside class="admin-sidebar">

    <p class="admin-sidebar-label">MANAGEMENT</p>

    <nav class="admin-navigation"
         aria-label="Administration navigation">

        <a href="{{ route('admin.dashboard') }}"
           class="admin-nav-link
           {{ request()->routeIs('admin.dashboard')
               ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('admin.accommodations.index') }}"
           class="admin-nav-link
           {{ request()->routeIs('admin.accommodations.*')
               ? 'active' : '' }}">
            Accommodations
        </a>

        <a href="{{ route('admin.reservations.index') }}"
           class="admin-nav-link
           {{ request()->routeIs('admin.reservations.*')
               ? 'active' : '' }}">
            Reservations
        </a>

    </nav>

    <div class="admin-sidebar-divider"></div>

    <p class="admin-sidebar-label">ACCOUNT</p>

    <a href="{{ url('/') }}"
       class="admin-nav-link">
        Public Website
    </a>

    <form method="POST"
          action="{{ route('admin.logout') }}">

        @csrf

        <button type="submit"
                class="admin-nav-link admin-logout">
            Sign Out
        </button>

    </form>

</aside>
