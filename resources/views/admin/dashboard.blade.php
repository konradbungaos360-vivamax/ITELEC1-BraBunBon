
@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('admin-heading', 'Admin Dashboard')

@section('admin-description',
    'Manage your boarding house efficiently.')

@section('admin-content')

<div class="admin-stats-grid">

    <article class="admin-stat-card">
        <p>Total Accommodations</p>
        <h2>{{ $totalAccommodations }}</h2>
        <small>Catalog records</small>
    </article>

    <article class="admin-stat-card">
        <p>Available Spaces</p>
        <h2>{{ $totalVacancies }}</h2>
        <small>Current vacancies</small>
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

<section class="admin-card">

    <div class="admin-card-heading">

        <div>
            <h2>Recent Reservations</h2>
            <p>Latest student accommodation requests.</p>
        </div>

        <a href="{{ route('admin.reservations.index') }}"
           class="admin-btn admin-btn-outline">
            View All
        </a>

    </div>

    <div class="admin-table-wrapper">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>Student</th>
                    <th>Accommodation</th>
                    <th>Move-in Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($recentReservations as $reservation)

                    <tr>

                        <td>{{ $reservation->student_name }}</td>

                        <td>
                            {{ $reservation->accommodation?->name
                                ?? 'Unavailable' }}
                        </td>

                        <td>
                            {{ \Illuminate\Support\Carbon::parse(
                                $reservation->move_in_date
                            )->format('M d, Y') }}
                        </td>

                        <td>
                            <span class="admin-status
                                status-{{ strtolower(
                                    $reservation->status
                                ) }}">

                                {{ $reservation->status }}

                            </span>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="admin-empty">
                            No reservation requests found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</section>

<div class="admin-quick-actions">

    <a href="{{ route('admin.accommodations.index') }}"
       class="admin-btn">
        Manage Accommodations
    </a>

    <a href="{{ route('admin.reservations.index') }}"
       class="admin-btn admin-btn-outline">
        Manage Reservations
    </a>

</div>

@endsection
