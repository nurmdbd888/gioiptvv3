<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\Order;
use App\Services\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $orders = $user->orders()->with('plan')->latest()->get();
        $active = $orders->filter(fn ($o) => in_array($o->status, ['active', 'trial']) && ! $o->is_expired);
        $pending = $orders->where('status', 'pending');
        $openTickets = $user->tickets()->whereIn('status', ['open', 'in_progress'])->count();

        return view('dashboard.index', compact('orders', 'active', 'pending', 'openTickets'));
    }

    public function subscriptions(Request $request)
    {
        $orders = $request->user()->orders()->with('plan')->latest()->get();
        return view('dashboard.subscriptions', compact('orders'));
    }

    public function order(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        $order->load('plan');
        return view('dashboard.order', compact('order'));
    }

    public function credentials(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        $order->load('plan');
        return view('dashboard.credentials', compact('order'));
    }

    public function resend(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        $ok = Notifier::credentials($order);
        return back()->with($ok ? 'status' : 'error', $ok ? 'Credentials sent to ' . $request->user()->email : 'Could not send the email. Please contact support.');
    }

    public function submitPaymentReference(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        abort_unless($order->status === 'pending', 422, 'This order is no longer awaiting payment.');

        $data = $request->validate([
            'payment_reference' => ['required', 'string', 'max:190'],
        ]);

        $order->update(['payment_reference' => trim($data['payment_reference'])]);
        AdminNotification::publish(
            'Payment reference submitted',
            $order->order_ref . ' submitted by ' . $request->user()->name,
            route('admin.orders.show', $order)
        );

        return back()->with('status', 'Payment reference submitted. We will verify it and activate your order.');
    }

    public function profile()
    {
        return view('dashboard.profile');
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:80'],
            'current_password' => ['nullable', 'required_with:new_password'],
            'new_password' => ['nullable', 'min:8', 'confirmed'],
        ]);

        if (! empty($data['new_password'])) {
            if (! Hash::check($data['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
            $user->password = Hash::make($data['new_password']);
        }

        $user->fill(['name' => $data['name'], 'phone' => $data['phone'] ?? null, 'country' => $data['country'] ?? null])->save();

        return back()->with('status', 'Profile updated.');
    }
}
