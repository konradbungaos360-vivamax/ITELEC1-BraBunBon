@extends('layouts.app')

@section('title', 'Home')

@section('content')

    <!-- Hero Section -->
    <section class="home-hero">
        <div class="container hero-grid">

            <div class="hero-content">

                <span class="eyebrow">
                    Student Accommodation in Mandaue City
                </span>

                <h1>Far from Home, Close to Convenience.</h1>

                <p>
                    Find comfortable and affordable student
                    accommodation at BraBunBon Boarding House.
                    Choose from private rooms and shared bed
                    spaces that suit your needs and budget.
                </p>

                <div class="hero-actions">

                    <a href="{{ route('accommodations.index') }}"
                       class="btn btn-primary">
                        Browse Accommodations
                    </a>

                    <a href="{{ route('contact.create') }}"
                       class="btn btn-outline">
                        Contact Us
                    </a>

                </div>

            </div>

            <div class="hero-visual">

                <svg viewBox="0 0 200 160"
                     class="hero-house-icon"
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

                <h2>A Space to Call Your Own</h2>

                <p>
                    Private rooms and shared bed spaces
                    for student living.
                </p>

            </div>

        </div>
    </section>

    <!-- Benefits Section -->
    <section class="section">
        <div class="container">

            <div class="section-heading">
                <h2 class="section-title">
                    Why Choose BraBunBon?
                </h2>

                <p class="section-description">
                    Accommodation options designed with
                    students in mind.
                </p>
            </div>

            <div class="card-grid">

                <article class="card benefit-card">

                    <span class="benefit-icon"
                          aria-hidden="true">01</span>

                    <h3>Student-Friendly Rates</h3>

                    <p>
                        Explore accommodation options that
                        suit different student budgets.
                    </p>

                </article>

                <article class="card benefit-card">

                    <span class="benefit-icon"
                          aria-hidden="true">02</span>

                    <h3>Flexible Room Choices</h3>

                    <p>
                        Choose between private rooms
                        and shared bed spaces according
                        to your preferences.
                    </p>

                </article>

                <article class="card benefit-card">

                    <span class="benefit-icon"
                          aria-hidden="true">03</span>

                    <h3>Convenient Location</h3>

                    <p>
                        Our boarding house is designed
                        for students looking for accommodation
                        in Mandaue City, Cebu.
                    </p>

                </article>

            </div>

        </div>
    </section>

    <!-- Featured Accommodations -->
    <section class="section featured-section">
        <div class="container">

            <div class="section-heading">

                <h2 class="section-title">
                    Featured Accommodations
                </h2>

                <p class="section-description">
                    Explore some of our available
                    accommodation options.
                </p>

            </div>

            <div class="card-grid">

                @forelse ($featuredAccommodations as $accommodation)

                    <article class="card featured-card">

                        <div class="room-visual">

                            <svg viewBox="0 0 80 60"
                                 aria-hidden="true">

                                <path d="M8 12 V52 M72 25 V52
                                         M8 44 H72
                                         M8 25 H72 V44
                                         M8 18 H28 V25"
                                      stroke="currentColor"
                                      stroke-width="4"
                                      fill="none"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>

                            </svg>

                        </div>

                        <span class="category-label">
                            {{ $accommodation->category->name }}
                        </span>

                        <h3>{{ $accommodation->name }}</h3>

                        <p class="room-description">
                            {{ $accommodation->description }}
                        </p>

                        <div class="room-price">
                            ₱{{ number_format($accommodation->rental_rate, 2) }}
                            <span>/ month</span>
                        </div>

                        <p class="room-availability">
                            {{ $accommodation->vacancies }}
                            available
                            {{ $accommodation->vacancies == 1
                                ? 'space' : 'spaces' }}
                        </p>

                    </article>

                @empty

                    <p>
                        No accommodations are currently available.
                        Please check again later.
                    </p>

                @endforelse

            </div>

            <div class="section-action">

                <a href="{{ route('accommodations.index') }}"
                   class="btn btn-primary">
                    View All Accommodations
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
                        Have questions about our rooms,
                        rates, or available spaces?
                        Send us an inquiry.
                    </p>
                </div>

                <a href="{{ route('contact.create') }}"
                   class="btn btn-primary">
                    Get in Touch
                </a>

            </div>

        </div>
    </section>

@endsection