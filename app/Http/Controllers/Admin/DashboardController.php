<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Order;
use App\Models\Product;
use App\Models\Ticket;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_events' => Event::count(),
            'upcoming_events' => Event::where('start_time', '>', now())->count(),
            'total_tickets_sold' => Ticket::where('status', 'paid')->count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total'),
            'total_users' => User::where('is_admin', false)->count(),
            'total_products' => Product::count(),
            'resale_listings' => Ticket::where('is_for_resale', true)->count(),
        ];

        $recentOrders = Order::with(['user', 'event'])->latest()->limit(10)->get();
        $upcomingEvents = Event::with(['venue', 'artist'])->where('start_time', '>', now())->orderBy('start_time')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'upcomingEvents'));
    }
}
