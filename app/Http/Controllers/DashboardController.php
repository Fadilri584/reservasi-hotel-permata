<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Guest;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBookings = Booking::count();
        $approvedBookings = Booking::where('status', 'approved')->count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $rejectedBookings = Booking::where('status', 'rejected')->count();
        $totalRevenue = Booking::where('status', 'approved')->sum('total_price');
        $totalGuests = Guest::count();

        $bookedRooms = Booking::where('status', 'approved')->pluck('room_id')->toArray();
        $availableRooms = Room::whereNotIn('id', $bookedRooms)->count();
        $bookedRoomCount = Room::whereIn('id', $bookedRooms)->count();

        $monthlyBookings = Booking::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('month')
            ->pluck('count', 'month');

        $monthlyBookingsData = array_fill(0, 12, 0);
        foreach ($monthlyBookings as $month => $count) {
            $monthlyBookingsData[$month - 1] = $count;
        }

        return view('admin.dashboard', compact(
            'totalBookings',
            'approvedBookings',
            'pendingBookings',
            'rejectedBookings',
            'totalRevenue',
            'totalGuests',
            'availableRooms',
            'bookedRoomCount',
            'monthlyBookingsData'
        ));
    }
}
