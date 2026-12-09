<footer class="site-footer">

    <div class="container footer-content">

        <div class="footer-about">
            <h3>BraBunBon Boarding House</h3>

            <p>
                Providing comfortable and convenient
                student accommodation in Mandaue City,
                Close to Matt Cogo.
            </p>
        </div>

        <div class="footer-links">
            <h3>Quick Links</h3>

            <ul>
                <li>
                    <a href="{{ url('/') }}">Home</a>
                </li>

                <li>
                    <a href="{{ url('/about') }}">About</a>
                </li>

                <li>
                    <a href="{{ url('/accommodations') }}">
                        Accommodations
                    </a>
                </li>

                <li>
                    <a href="{{ url('/contact') }}">
                        Contact Us
                    </a>
                </li>

                <li>
                    <a href="{{ route('reservations.track') }}">
                        Track Reservation
                    </a>
                </li>
            </ul>
        </div>

        <div class="footer-location">
            <h3>Location</h3>

            <p>Mandaue City, Cebu, Philippines</p>
        </div>

    </div>

    <div class="footer-bottom">
        <div class="container">
            <p>
                &copy; {{ date('Y') }} BraBunBon Boarding House.
                All rights reserved.
            </p>

            <p>
                IT-ELEC 1 Final Project | Group BraBunBon
            </p>
        </div>
    </div>

</footer>