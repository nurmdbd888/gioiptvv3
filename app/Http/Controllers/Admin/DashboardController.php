<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $now = now();
        $live = ['active', 'trial'];

        $stats = [
            'orders' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'payment_submitted' => Order::where('status', 'pending')->whereNotNull('payment_reference')->count(),
            'active' => Order::whereIn('status', $live)->where('expiry_date', '>', $now)->count(),
            'expiring' => Order::whereIn('status', $live)->whereBetween('expiry_date', [$now, $now->copy()->addDays(7)])->count(),
            'expired' => Order::where(fn ($q) => $q->where('status', 'expired')->orWhere('expiry_date', '<=', $now))
                ->whereNotIn('status', ['cancelled'])->count(),
            'customers' => User::where('role', 'customer')->count(),
            'month_revenue' => (float) Order::where('payment_status', 'paid')->where('created_at', '>=', $now->copy()->startOfMonth())->sum('price'),
            'open_tickets' => Ticket::whereIn('status', ['open', 'in_progress'])->count(),
            'published_posts' => BlogPost::published()->count(),
        ];

        $labels = $orderCounts = $revenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = $now->copy()->subMonthsNoOverflow($i);
            $range = [$m->copy()->startOfMonth(), $m->copy()->endOfMonth()];
            $labels[] = $m->format('M');
            $orderCounts[] = Order::whereBetween('created_at', $range)->count();
            $revenue[] = (float) Order::whereBetween('created_at', $range)->sum('price');
        }

        $recent = Order::with('user', 'plan')->latest()->limit(10)->get();
        $paymentQueue = Order::with('user', 'plan')->where('status', 'pending')->whereNotNull('payment_reference')->latest('updated_at')->limit(5)->get();
        $pendingQueue = Order::with('user', 'plan')->where('status', 'pending')->whereNull('payment_reference')->latest()->limit(5)->get();
        $ticketQueue = Ticket::with('user')->whereIn('status', ['open', 'in_progress'])->latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'labels', 'orderCounts', 'revenue', 'recent', 'paymentQueue', 'pendingQueue', 'ticketQueue'));
    }
}
