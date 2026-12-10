
@extends('layouts.app')

@section('title', 'Accommodations')

@section('content')

    <!-- Catalog Introduction -->
    <section class="catalog-hero">
        <div class="container">

            <div class="catalog-banner">

                <span class="eyebrow">
                    Find Your Student Home
                </span>

                <h1>Explore Our Accommodations</h1>

                <p>
                    Browse our private rooms and shared bed
                    spaces. Find accommodation that suits
                    your needs, preferences, and budget.
                </p>

            </div>

        </div>
    </section>

    <!-- Accommodation Catalog -->
    <section class="section catalog-section">
        <div class="container">

            <!-- Search and Category Filter -->
            <form method="GET"
                  action="{{ route('accommodations.index') }}"
                  class="catalog-filter">

                <div class="filter-field">

                    <label for="search">
                        Search Accommodations
                    </label>

                    <input type="search"
                           id="search"
                           name="search"
                           maxlength="150"
                           value="{{ old('search', $search) }}"
                           placeholder="Enter accommodation name...">

                    @error('search')
                        <small class="filter-error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>

                <div class="filter-field">

                    <label for="category">
                        Category
                    </label>

                    <select name="category" id="category">

                        <option value="">
                            All Categories
                        </option>

                        @foreach ($categories as $item)

                            <option value="{{ $item->id }}"
                                @selected((string) old('category', $category) === (string) $item->id)>

                                {{ $item->name }}

                            </option>

                        @endforeach

                    </select>

                    @error('category')
                        <small class="filter-error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>

                <div class="filter-actions">

                    <button type="submit"
                            class="btn btn-primary">
                        Search
                    </button>

                    <a href="{{ route('accommodations.index') }}"
                       class="btn btn-outline">
                        Reset
                    </a>

                </div>

            </form>

            <div class="catalog-heading">

                <div>
                    <h2 class="section-title">
                        Available Accommodation Options
                    </h2>

                    <p class="section-description">
                        View rental rates, room capacities,
                        and current vacancies.
                    </p>
                </div>

                <p class="catalog-count">
                    Showing {{ $accommodations->count() }}
                    {{ $accommodations->count() == 1
                        ? 'accommodation'
                        : 'accommodations' }}
                </p>

            </div>

            <div class="card-grid">

                @forelse ($accommodations as $accommodation)

                    <article class="card accommodation-card">

                        <!-- Room Illustration -->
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

                        <!-- Category -->
                        <span class="category-label">
                            {{ $accommodation->category->name }}
                        </span>

                        <!-- Accommodation Name -->
                        <h3>{{ $accommodation->name }}</h3>

                        <!-- Description -->
                        <p class="room-description">
                            {{ $accommodation->description }}
                        </p>

                        <!-- Rental Price -->
                        <div class="room-price">

                            ₱{{ number_format(
                                $accommodation->rental_rate, 2
                            ) }}

                        </div>

                        <p class="rental-unit">

                            @if ($accommodation->category->name === 'Shared Bed Space')
                                Per bed space / month
                            @else
                                Per room / month
                            @endif

                        </p>

                        <!-- Accommodation Details -->
                        <div class="accommodation-details">

                            <div class="detail-row">
                                <span>Capacity</span>

                                <strong>
                                    {{ $accommodation->capacity }}
                                    {{ $accommodation->capacity == 1
                                        ? 'person'
                                        : 'people' }}
                                </strong>
                            </div>

                            <div class="detail-row">
                                <span>Vacancies</span>

                                <strong>
                                    {{ $accommodation->vacancies }}
                                </strong>
                            </div>

                        </div>

                        <!-- Availability Status -->
                        @if ($accommodation->vacancies > 0)

                            <div class="availability-status available">

                                {{ $accommodation->vacancies }}

                                available

                                {{ $accommodation->vacancies == 1
                                    ? 'space'
                                    : 'spaces' }}

                            </div>

                        @else

                            <div class="availability-status unavailable">
                                No Available Spaces
                            </div>

                        @endif

                        <!-- Accommodation Actions -->
                        <div class="room-reservation-actions">

                            @if ($accommodation->vacancies > 0)

                                <a href="{{ route('reservations.create', $accommodation) }}"
                                   class="btn btn-primary">

                                    Request Reservation

                                </a>

                            @else

                                <button type="button"
                                        class="btn btn-unavailable"
                                        disabled>

                                    Unavailable

                                </button>

                            @endif

                            <a href="{{ route('contact.create') }}"
                               class="btn btn-outline">

                                Send Inquiry

                            </a>

                        </div>

                    </article>

                @empty

                    <div class="card catalog-empty">

                        <h3>No Accommodations Found</h3>

                        <p>
                            No accommodations match your search
                            or selected category. Try another
                            keyword or reset the filters.
                        </p>

                        <a href="{{ route('accommodations.index') }}"
                           class="btn btn-primary">

                            View All Accommodations

                        </a>

                    </div>

                @endforelse

            </div>

        </div>
    </section>

    <!-- Call to Action -->
    <section class="section">

        <div class="container">

            <div class="home-cta">

                <div>

                    <h2>Need Help Choosing a Room?</h2>

                    <p>
                        Contact us for questions about
                        rental rates, room options,
                        and available spaces.
                    </p>

                </div>

                <a href="{{ route('contact.create') }}"
                   class="btn btn-primary">

                    Contact Us

                </a>

            </div>

        </div>

    </section>

@endsection
