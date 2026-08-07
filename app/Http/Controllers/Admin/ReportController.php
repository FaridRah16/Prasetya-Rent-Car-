<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Display reports and statistics page with filtering, sorting, and print preview.
     */
    public function index(Request $request)
    {
        // Filter & Sorting inputs
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $status = $request->input('status');
        $paymentStatus = $request->input('payment_status');
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');

        // Query for filtered bookings list
        $query = Booking::with(['user', 'car', 'driver']);

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }
        if ($status) {
            $query->where('status', $status);
        }
        if ($paymentStatus) {
            $query->where('payment_status', $paymentStatus);
        }

        // Allowed sorting columns
        $allowedSorts = ['created_at', 'total_price', 'start_date', 'end_date', 'id'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'created_at';
        }
        $sortOrder = strtolower($sortOrder) === 'asc' ? 'asc' : 'desc';

        $filteredBookings = (clone $query)->orderBy($sortBy, $sortOrder)->get();

        // Print Mode View (Halaman Khusus Cetak Laporan)
        if ($request->has('print')) {
            $filteredTotalRevenue = (clone $query)
                ->where('payment_status', 'paid')
                ->where('status', '!=', 'cancelled')
                ->sum('total_price');

            return view('admin.reports_print', compact(
                'filteredBookings',
                'filteredTotalRevenue',
                'startDate',
                'endDate',
                'status',
                'paymentStatus',
                'sortBy',
                'sortOrder'
            ));
        }

        // Overall stats
        $totalBookings = Booking::count();
        $completedBookings = Booking::where('status', 'completed')->count();
        $cancelledBookings = Booking::where('status', 'cancelled')->count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();
        $ongoingBookings = Booking::where('status', 'ongoing')->count();

        // Revenue stats
        $totalRevenue = Booking::where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled')
            ->sum('total_price');
        $monthRevenue = Booking::whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled')
            ->sum('total_price');

        $filteredTotalRevenue = (clone $query)
            ->where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled')
            ->sum('total_price');

        // Resource counts
        $totalCars = Car::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalDrivers = User::where('role', 'driver')->count();

        // Monthly booking stats (last 6 months)
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyStats[] = [
                'month' => $date->translatedFormat('M Y'),
                'bookings' => Booking::whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->count(),
                'revenue' => Booking::whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->where('payment_status', 'paid')
                    ->where('status', '!=', 'cancelled')
                    ->sum('total_price'),
            ];
        }

        // Top cars by booking count
        $topCars = Car::withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.reports', compact(
            'totalBookings',
            'completedBookings',
            'cancelledBookings',
            'pendingBookings',
            'confirmedBookings',
            'ongoingBookings',
            'totalRevenue',
            'monthRevenue',
            'filteredTotalRevenue',
            'totalCars',
            'totalCustomers',
            'totalDrivers',
            'monthlyStats',
            'topCars',
            'filteredBookings',
            'startDate',
            'endDate',
            'status',
            'paymentStatus',
            'sortBy',
            'sortOrder'
        ));
    }
}
