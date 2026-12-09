@extends('layouts.app')

@section('title', 'About Us')

@section('content')

    <!-- About Hero -->
    <section class="about-hero">
        <div class="container">

            <div class="about-banner">

                <span class="eyebrow">
                    Get to Know Us
                </span>

                <h1>About BraBunBon</h1>

                <p>
                    A welcoming place for students
                    seeking comfortable and affordable
                    accommodation in Mandaue City.
                </p>

            </div>

        </div>
    </section>

    <!-- Our Story -->
    <section class="section">
        <div class="container about-story-grid">

            <div class="about-visual">

                <svg viewBox="0 0 200 160"
                     aria-hidden="true">

                    <path d="M15 75 L100 10 L185 75"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="7"
                          stroke-linecap="round"
                          stroke-linejoin="round"/>

                    <path d="M35 65 V145 H165 V65"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="6"
                          stroke-linejoin="round"/>

                    <rect x="83" y="93"
                          width="34" height="52"
                          rx="2"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="5"/>

                    <rect x="49" y="80"
                          width="20" height="25"
                          rx="2"
                          fill="currentColor"/>

                    <rect x="131" y="80"
                          width="20" height="25"
                          rx="2"
                          fill="currentColor"/>

                </svg>

                <h2>Student Living Made Simple</h2>

            </div>

            <div class="about-story-content">

                <span class="eyebrow">
                    Who We Are
                </span>

                <h2 class="section-title">
                    Our Story
                </h2>

                <p>
                    BraBunBon Boarding House is a fictional
                    boarding house organization located in
                    Mandaue City, Cebu, designed to provide
                    accommodation options for students.
                </p>

                <p>
                    We understand that finding a suitable
                    place to stay is an important part
                    of student life. Our boarding house
                    offers private rooms and shared bed
                    spaces to accommodate different needs,
                    preferences, and budgets.
                </p>

                <p>
                    Through our Boarding House Management
                    System, students can conveniently browse
                    accommodations, check rental rates and
                    vacancies, and send inquiries online.
                </p>

            </div>

        </div>
    </section>

    <!-- Mission and Vision -->
    <section class="section about-values-section">
        <div class="container">

            <div class="section-heading">

                <h2 class="section-title">
                    Our Mission and Vision
                </h2>

                <p class="section-description">
                    Our commitment to student accommodation.
                </p>

            </div>

            <div class="about-two-column">

                <article class="card about-value-card">

                    <span class="benefit-icon"
                          aria-hidden="true">01</span>

                    <h3>Our Mission</h3>

                    <p>
                        To provide students with accessible,
                        affordable, and comfortable accommodation
                        options while simplifying the process
                        of finding available rooms and bed spaces,
                        while still being close to Matt Cogo.
                    </p>

                </article>

                <article class="card about-value-card">

                    <span class="benefit-icon"
                          aria-hidden="true">02</span>

                    <h3>Our Vision</h3>

                    <p>
                        To become a trusted student accommodation
                        provider that uses technology to make
                        boarding house services more convenient,
                        organized, and accessible.
                    </p>

                </article>

            </div>

        </div>
    </section>

    <!-- Accommodation Options -->
    <section class="section">
        <div class="container">

            <div class="section-heading">

                <h2 class="section-title">
                    Our Accommodation Options
                </h2>

                <p class="section-description">
                    Choose the accommodation that
                    best suits your student lifestyle.
                </p>

            </div>

            <div class="about-two-column">

                <article class="card about-option-card">

                    <span class="category-label">
                        Individual Accommodation
                    </span>

                    <h3>Private Rooms</h3>

                    <p>
                        Private rooms offer students an
                        individual living space for greater
                        privacy and personal comfort.
                    </p>

                    <a href="{{ route('accommodations.index') }}"
                       class="btn btn-outline">
                        Browse Accommodations
                    </a>

                </article>

                <article class="card about-option-card">

                    <span class="category-label">
                        Shared Accommodation
                    </span>

                    <h3>Shared Bed Spaces</h3>

                    <p>
                        Shared bed spaces provide an affordable
                        accommodation option for students
                        who prefer sharing a room with others.
                    </p>

                    <a href="{{ route('accommodations.index') }}"
                       class="btn btn-outline">
                        Browse Accommodations
                    </a>

                </article>

            </div>

        </div>
    </section>

    <!-- Location -->
    <section class="section about-location-section">
        <div class="container">

            <div class="about-location-card">

                <span class="eyebrow">
                    Our Location
                </span>

                <h2>Mandaue City, Cebu</h2>

                <p>
                    BraBunBon Boarding House is designed
                    for students seeking accommodation
                    in Mandaue City, Philippines.
                </p>

                <p>
                    For questions about accommodation
                    options, rental rates, or vacancies,
                    please send us an inquiry.
                </p>

                <a href="{{ route('contact.create') }}"
                   class="btn btn-primary">
                    Contact Us
                </a>

            </div>

        </div>
    </section>

    <!-- Call to Action -->
    <section class="section">
        <div class="container">

            <div class="home-cta">

                <div>

                    <h2>Find Your Next Student Home.</h2>

                    <p>
                        Explore our private rooms and
                        shared bed spaces today.
                    </p>

                </div>

                <a href="{{ route('accommodations.index') }}"
                   class="btn btn-primary">
                    Browse Accommodations
                </a>

            </div>

        </div>
    </section>

@endsection