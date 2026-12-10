
@extends('layouts.admin')

@section('title', 'Manage Reservations')

@section('admin-heading', 'Manage Reservations')

@section('admin-description',
    'Review and manage student accommodation requests.')

@section('admin-content')

{{-- RESERVATION STATISTICS --}}

<div class="admin-stats-grid admin-reservation-stats">

    <article class="admin-stat-card">

        <p>Total Reservations</p>

        <h2>{{ $totalReservations }}</h2>

        <small>All reservation records</small>

    </article>

    <article class="admin-stat-card">

        <p>Pending Requests</p>

        <h2>{{ $pendingReservations }}</h2>

        <small>Awaiting approval</small>

    </article>

    <article class="admin-stat-card">

        <p>Approved Requests</p>

        <h2>{{ $approvedReservations }}</h2>

        <small>Accepted reservations</small>

    </article>

</div>

{{-- SEARCH AND FILTERS --}}

<section class="admin-card">

    <h2>Search and Filter</h2>

    @if ($errors->any())

        <div class="admin-filter-errors" role="alert">

            @foreach ($errors->all() as $error)

                <p>{{ $error }}</p>

            @endforeach

        </div>

    @endif

    <form
        method="GET"
        action="{{ route('admin.reservations.index') }}"
        class="admin-filter-grid admin-reservation-filter">

        <div class="admin-form-group">

            <label for="search">
                Search Reservations
            </label>

            <input
                type="text"
                id="search"
                name="search"
                value="{{ $search }}"
                maxlength="150"
                class="admin-input"
                placeholder="Student name or reference number...">

        </div>

        <div class="admin-form-group">

            <label for="status">
                Reservation Status
            </label>

            <select
                id="status"
                name="status"
                class="admin-input">

                <option value="">
                    All Statuses
                </option>

                @foreach ($statuses as $option)

                    <option
                        value="{{ $option }}"
                        @selected($status === $option)>

                        {{ $option }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="admin-filter-actions">

            <button
                type="submit"
                class="admin-btn">

                Search

            </button>

            <a href="{{ route('admin.reservations.index') }}"
               class="admin-btn admin-btn-outline">

                Reset

            </a>

        </div>

    </form>

</section>

{{-- RESERVATION LISTING --}}

<section class="admin-card">

    <div class="admin-card-heading">

        <div>

            <h2>Reservation List</h2>

            <p>
                Showing {{ $reservations->total() }}
                reservation(s).
            </p>

        </div>

    </div>

    <div class="admin-table-wrapper">

        <table class="admin-table admin-reservation-table">

            <thead>

                <tr>
                    <th>Reference Number</th>
                    <th>Student</th>
                    <th>Accommodation</th>
                    <th>Move-in Date</th>
                    <th>Date Submitted</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($reservations as $reservation)

                    <tr>

                        <td>

                            <strong class="admin-reference">

                                {{ $reservation->reference_no }}

                            </strong>

                        </td>

                        <td>

                            {{ $reservation->student_name }}

                        </td>

                        <td>

                            <strong>

                                {{ $reservation->accommodation?->name
                                    ?? 'Unavailable' }}

                            </strong>

                            <small class="admin-table-detail">

                                {{ $reservation->accommodation?->category?->name
                                    ?? 'Uncategorized' }}

                            </small>

                        </td>

                        <td class="admin-date">

                            {{ \Illuminate\Support\Carbon::parse(
                                $reservation->move_in_date
                            )->format('M d, Y') }}

                        </td>

                        <td class="admin-date">

                            {{ $reservation->created_at?->format('M d, Y')
                                ?? 'Not recorded' }}

                        </td>

                        <td>

                            <span class="admin-status
                                status-{{ strtolower($reservation->status) }}">

                                {{ $reservation->status }}

                            </span>

                        </td>

                        <td>

                            <a href="{{ route(
                                'admin.reservations.show',
                                $reservation
                            ) }}"
                               class="admin-btn
                                      admin-btn-outline
                                      admin-btn-small">

                                Manage

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="admin-empty">

                            <strong>
                                No reservations found.
                            </strong>

                            <p>
                                There are no reservation records
                                matching your search or filters.
                            </p>

                            <a href="{{ route(
                                'admin.reservations.index'
                            ) }}"
                               class="admin-btn
                                      admin-btn-outline">

                                Clear Filters

                            </a>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}

    <div class="admin-pagination">

        <p>

            Showing
            {{ $reservations->firstItem() ?? 0 }}
            to
            {{ $reservations->lastItem() ?? 0 }}
            of
            {{ $reservations->total() }}
            reservations

        </p>

        @if ($reservations->hasPages())

            <div class="admin-pagination-links">

                @if ($reservations->onFirstPage())

                    <button
                        type="button"
                        class="admin-btn
                               admin-btn-outline
                               admin-btn-small"
                        disabled>

                        Previous

                    </button>

                @else

                    <a href="{{ $reservations->previousPageUrl() }}"
                       class="admin-btn
                              admin-btn-outline
                              admin-btn-small">

                        Previous

                    </a>

                @endif

                <span class="admin-page-number">

                    Page {{ $reservations->currentPage() }}
                    of {{ $reservations->lastPage() }}

                </span>

                @if ($reservations->hasMorePages())

                    <a href="{{ $reservations->nextPageUrl() }}"
                       class="admin-btn
                              admin-btn-outline
                              admin-btn-small">

                        Next

                    </a>

                @else

                    <button
                        type="button"
                        class="admin-btn
                               admin-btn-outline
                               admin-btn-small"
                        disabled>

                        Next

                    </button>

                @endif

            </div>

        @endif

    </div>

</section>

@endsection
