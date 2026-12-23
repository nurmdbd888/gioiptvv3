<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Renewal;
use App\Models\User;
use App\Services\Notifier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $this->filteredQuery($request)->paginate(20)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function export(Request $request)
    {
        $orders = $this->filteredQuery($request)->get();
        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Order', 'Customer', 'Email', 'Plan', 'Status', 'Payment status', 'Payment provider', 'Payment reference', 'Price', 'Devices', 'Start date', 'Expiry date', 'Created']);
            foreach ($orders as $order) {
                fputcsv($out, [$order->order_ref, $order->user->name, $order->user->email, $order->plan->name, $order->effective_status, $order->payment_status, $order->payment_provider, $order->payment_reference, $order->price, $order->devices, $order->start_date?->toDateTimeString(), $order->expiry_date?->toDateTimeString(), $order->created_at?->toDateTimeString()]);
            }
            fclose($out);
        }, 'gio-iptv-orders-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function bulkUpdate(Request $request)
    {
        $data = $request->validate([
            'order_ids' => ['required', 'array', 'min:1'],
            'order_ids.*' => ['integer', 'exists:orders,id'],
            'status' => ['required', 'in:pending,active,trial,expired,suspended,cancelled,completed'],
        ]);

        $updated = Order::whereIn('id', $data['order_ids'])->update(['status' => $data['status']]);
        return back()->with('status', $updated . ' order(s) updated to ' . $data['status'] . '.');
    }

    public function create(Request $request)
    {
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->orderBy('duration_months')->get();
        $preUser = $request->query('user') ? User::find($request->query('user')) : null;
        return view('admin.orders.create', compact('plans', 'preUser'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_mode' => ['required', 'in:existing,new'],
            'user_id' => ['required_if:customer_mode,existing', 'nullable', 'exists:users,id'],
            'new_name' => ['required_if:customer_mode,new', 'nullable', 'string', 'max:100'],
            'new_email' => ['required_if:customer_mode,new', 'nullable', 'email', 'unique:users,email'],
            'new_phone' => ['nullable', 'string', 'max:40'],
            'new_country' => ['nullable', 'string', 'max:80'],
            'plan_id' => ['required', 'exists:plans,id'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,trial,suspended'],
            'devices' => ['required', 'integer', 'between:1,4'],
            'start_date' => ['nullable', 'date'],
            'expiry_date' => ['nullable', 'date'],
        ] + $this->credentialRules());

        if ($data['customer_mode'] === 'new') {
            $user = User::create([
                'name' => $data['new_name'],
                'email' => strtolower($data['new_email']),
                'password' => Hash::make(Str::random(14)),
                'phone' => $data['new_phone'] ?? null,
                'country' => $data['new_country'] ?? null,
                'role' => 'customer',
            ]);
        } else {
            $user = User::findOrFail($data['user_id']);
        }

        $plan = Plan::findOrFail($data['plan_id']);
        $start = ! empty($data['start_date']) ? Carbon::parse($data['start_date']) : now();
        $expiry = ! empty($data['expiry_date']) ? Carbon::parse($data['expiry_date'])->setTimeFrom($start) : $plan->expiryFrom($start);

        $order = Order::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => $data['status'],
            'price' => $data['price'] ?? $plan->price,
            'devices' => $data['devices'],
            'start_date' => $start,
            'expiry_date' => $expiry,
        ] + $this->credentialData($data));

        $msg = 'Order ' . $order->order_ref . ' created.';
        if ($request->boolean('send_email')) {
            $msg .= Notifier::credentials($order) ? ' Credentials emailed.' : ' (Email failed - check Settings > Email.)';
        }

        return redirect()->route('admin.orders.show', $order)->with('status', $msg);
    }

    public function show(Order $order)
    {
        $order->load('user', 'plan', 'renewals');
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,active,trial,expired,suspended,cancelled,completed'],
            'price' => ['required', 'numeric', 'min:0'],
            'devices' => ['required', 'integer', 'between:1,4'],
            'expiry_date' => ['required', 'date'],
            'payment_status' => ['required', 'in:unpaid,paid,failed,refunded'],
            'payment_provider' => ['nullable', 'string', 'max:40'],
            'payment_reference' => ['nullable', 'string', 'max:190'],
        ] + $this->credentialRules());

        $expiry = Carbon::parse($data['expiry_date'])->setTimeFrom($order->expiry_date);

        $order->update([
            'status' => $data['status'],
            'price' => $data['price'],
            'devices' => $data['devices'],
            'expiry_date' => $expiry,
            'payment_status' => $data['payment_status'],
            'payment_provider' => $data['payment_provider'] ?? null,
            'payment_reference' => $data['payment_reference'] ?? null,
            'paid_at' => $data['payment_status'] === 'paid' ? ($order->paid_at ?: now()) : null,
        ] + $this->credentialData($data));

        return back()->with('status', 'Order updated.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('status', 'Order deleted.');
    }

    public function markPaid(Order $order)
    {
        $order->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
            'status' => 'active',
        ]);
        return back()->with('status', 'Payment marked as paid and order activated.');
    }

    public function renew(Request $request, Order $order)
    {
        $data = $request->validate([
            'months' => ['required', 'integer', 'in:1,3,6,12,24'],
            'price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $base = $order->expiry_date->isFuture() ? $order->expiry_date : now();
        $new = $base->copy()->addMonthsNoOverflow($data['months']);

        $order->update(['expiry_date' => $new, 'status' => 'active', 'last_reminder_days' => null]);
        Renewal::create([
            'order_id' => $order->id,
            'added_months' => $data['months'],
            'price' => $data['price'] ?? 0,
            'new_expiry' => $new,
        ]);

        return back()->with('status', "Renewed +{$data['months']} month(s). New expiry: " . $new->format('d M Y'));
    }

    public function sendCredentials(Request $request, Order $order)
    {
        $data = $request->validate($this->credentialRules());
        $credentialData = $this->credentialData($data);
        $credentialValues = collect($credentialData)->filter(fn ($value) => filled($value));

        $existingCredentials = collect($this->credentialData($order->only(array_keys($credentialData))))->filter(fn ($value) => filled($value));
        if ($credentialValues->isEmpty() && $existingCredentials->isEmpty()) {
            return back()->with('error', 'Add at least one stream credential before sending.');
        }

        if ($credentialValues->isNotEmpty()) {
            $order->update($credentialData);
        }
        $ok = Notifier::credentials($order);
        if ($ok) {
            $order->update(['status' => 'completed']);
        }

        return back()->with($ok ? 'status' : 'error', $ok
            ? 'Credentials saved and emailed to ' . $order->user->email
            : 'Email failed. Check ZeptoMail token / from address in Settings > Email, and storage/logs/laravel.log.');
    }

    private function credentialRules(): array
    {
        return [
            'm3u_url' => ['nullable', 'string'],
            'epg_url' => ['nullable', 'string'],
            'portal_url' => ['nullable', 'string'],
            'xtream_host' => ['nullable', 'string'],
            'xtream_name' => ['nullable', 'string', 'max:100'],
            'xtream_username' => ['nullable', 'string', 'max:150'],
            'xtream_password' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string'],
        ];
    }

    private function filteredQuery(Request $request)
    {
        $q = Order::with('user', 'plan')->latest();
        if ($s = trim((string) $request->query('search'))) {
            $q->where(function ($w) use ($s) {
                $w->where('order_ref', 'like', "%{$s}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
            });
        }
        if ($st = $request->query('status')) $q->where('status', $st);
        if ($payment = $request->query('payment_status')) $q->where('payment_status', $payment);
        if (in_array($request->query('expiring'), ['7', '30'])) {
            $q->whereIn('status', ['active', 'trial'])->whereBetween('expiry_date', [now(), now()->addDays((int) $request->query('expiring'))]);
        }
        return $q;
    }

    private function credentialData(array $d): array
    {
        return [
            'm3u_url' => $d['m3u_url'] ?? null,
            'epg_url' => $d['epg_url'] ?? null,
            'portal_url' => $d['portal_url'] ?? null,
            'xtream_host' => $d['xtream_host'] ?? null,
            'xtream_name' => $d['xtream_name'] ?? null,
            'xtream_username' => $d['xtream_username'] ?? null,
            'xtream_password' => $d['xtream_password'] ?? null,
            'notes' => $d['notes'] ?? null,
        ];
    }
}
