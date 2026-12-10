<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAccommodations = Accommodation::count();

        $totalVacancies = (int) Accommodation::sum(
            'vacancies'
        );

        $pendingReservations = Reservation::where(
            'status',
            'Pending'
        )->count();

        $approvedReservations = Reservation::where(
            'status',
            'Approved'
        )->count();

        $recentReservations = Reservation::with(
            'accommodation'
        )
            ->latest('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalAccommodations',
            'totalVacancies',
            'pendingReservations',
            'approvedReservations',
            'recentReservations'
        ));
    }
}
