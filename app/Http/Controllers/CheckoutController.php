<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\Order;
use App\Models\Plan;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CheckoutController extends Controller
{
    public function show(Request $request)
    {
        $selection = $this->selection($request);
        if (! $selection) {
            return redirect()->route('home')->with('error', 'Please choose a valid subscription plan first.');
        }

        return view('checkout', $selection + [
            'customer' => $request->user(),
            'paymentProvider' => Settings::get('payment_provider', 'Manual payment'),
            'paymentCurrency' => Settings::get('payment_currency', 'USD'),
            'paymentInstructions' => Settings::get('payment_instructions'),
            'paymentContact' => Settings::get('payment_contact'),
        ]);
    }

    public function store(Request $request)
    {
        $customer = $request->user();
        $data = $request->validate([
            'name' => [$customer ? 'nullable' : 'required', 'string', 'max:100'],
            'email' => [$customer ? 'nullable' : 'required', 'email', 'max:150'],
            'password' => [$customer ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:80'],
            'plan_id' => ['required', 'exists:plans,id'],
            'devices' => ['required', 'integer', 'between:1,4'],
            'terms' => ['accepted'],
        ]);

        if (! $customer && User::where('email', strtolower($data['email']))->exists()) {
            return back()->withInput()->withErrors(['email' => 'An account already exists for this email. Please sign in before ordering.']);
        }

        $plan = Plan::where('is_active', true)->findOrFail($data['plan_id']);
        $start = now();
        $isTrial = $plan->duration_months === 0;
        $price = $isTrial ? 0 : (float) $plan->price + ((float) Settings::get($plan->type === 'FOUR_K' ? 'device_addon_4k' : 'device_addon_regular', 0) * ((int) $data['devices'] - 1));

        [$user, $order] = DB::transaction(function () use ($customer, $data, $plan, $start, $isTrial, $price) {
            $user = $customer ?: User::create([
                'name' => $data['name'],
                'email' => strtolower($data['email']),
                'password' => Hash::make($data['password']),
                'phone' => $data['phone'] ?? null,
                'country' => $data['country'] ?? null,
                'role' => 'customer',
            ]);

            if ($customer && (($data['phone'] ?? null) || ($data['country'] ?? null))) {
                $user->fill([
                    'phone' => $data['phone'] ?? $user->phone,
                    'country' => $data['country'] ?? $user->country,
                ])->save();
            }

            $order = Order::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'status' => $isTrial ? 'trial' : 'pending',
                'payment_status' => $isTrial ? 'paid' : 'unpaid',
                'payment_provider' => $isTrial ? null : Settings::get('payment_provider', 'Manual payment'),
                'paid_at' => $isTrial ? $start : null,
                'price' => $price,
                'devices' => $data['devices'],
                'start_date' => $start,
                'expiry_date' => $plan->expiryFrom($start),
                'imported_from' => 'website_checkout',
                'notes' => $isTrial ? 'Created through website free trial checkout.' : 'Created through website checkout; payment gateway pending configuration.',
            ]);

            return [$user, $order];
        });

        AdminNotification::publish('New website order', $order->order_ref . ' for ' . $user->name, route('admin.orders.show', $order));
        if (! $customer) {
            Auth::login($user);
        }
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', $isTrial
            ? 'Your free trial is active.'
            : 'Your order was received. Support will confirm payment and activate it shortly.');
    }

    private function selection(Request $request): ?array
    {
        $server = in_array($request->query('server'), ['REGULAR', 'FOUR_K'], true) ? $request->query('server') : 'REGULAR';
        $months = (string) $request->query('months', '3');
        $devices = max(1, min(4, (int) $request->query('devices', 1)));
        $duration = $months === 'trial' ? 0 : (int) $months;
        if ($months !== 'trial' && ! in_array($duration, [1, 3, 6, 12, 24], true)) {
            return null;
        }

        $plan = Plan::where('type', $server)->where('duration_months', $duration)->where('is_active', true)->first();
        if (! $plan) {
            return null;
        }

        $isTrial = $duration === 0;
        $price = $isTrial ? 0 : (float) $plan->price + ((float) Settings::get($server === 'FOUR_K' ? 'device_addon_4k' : 'device_addon_regular', 0) * ($devices - 1));
        return compact('plan', 'server', 'months', 'devices', 'price', 'isTrial');
    }
}
