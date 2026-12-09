<nav class="site-navigation" aria-label="Main navigation">
    <div class="container navigation-content">

        <button
            type="button"
            class="menu-toggle"
            aria-label="Toggle navigation menu"
            aria-expanded="false"
            aria-controls="navigation-links"
            id="menu-toggle">

            <span aria-hidden="true">&#9776;</span> Menu

        </button>

        <ul class="navigation-links" id="navigation-links">

            <li>
                <a href="{{ url('/') }}"
                   class="{{ request()->is('/') ? 'active' : '' }}">
                    Home
                </a>
            </li>

            <li>
                <a href="{{ url('/about') }}"
                   class="{{ request()->is('about') ? 'active' : '' }}">
                    About
                </a>
            </li>

            <li>
                <a href="{{ route('accommodations.index') }}"
                   class="{{ request()->is('accommodations', 'accommodations/*') ? 'active' : '' }}">
                    Accommodations
                </a>
            </li>

            <li>
                <a href="{{ route('reservations.track') }}"
                   class="{{ request()->is('reservations/*') ? 'active' : '' }}">
                    Track Reservation
                </a>
            </li>

            <li>
                <a href="{{ url('/contact') }}"
                   class="{{ request()->is('contact') ? 'active' : '' }}">
                    Contact Us
                </a>
            </li>

        </ul>

    </div>
</nav>

@push('scripts')
<script>
    const menuToggle = document.getElementById('menu-toggle');
    const navigationLinks = document.getElementById('navigation-links');

    menuToggle.addEventListener('click', function () {
        const isOpen = navigationLinks.classList.toggle('show');

        menuToggle.setAttribute('aria-expanded', isOpen);
    });
</script>
@endpush