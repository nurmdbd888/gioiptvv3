<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $q = User::where('role', 'customer')->withCount('orders')->latest();
        if ($s = trim((string) $request->query('search'))) {
            $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
        }
        $customers = $q->paginate(25)->withQueryString();
        return view('admin.customers.index', compact('customers'));
    }

    public function export(Request $request)
    {
        $query = User::where('role', 'customer')->withCount('orders')->latest();
        if ($s = trim((string) $request->query('search'))) {
            $query->where(fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
        }
        $customers = $query->get();
        return response()->streamDownload(function () use ($customers) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Name', 'Email', 'Phone', 'Country', 'Active', 'Orders', 'Joined']);
            foreach ($customers as $customer) {
                fputcsv($out, [$customer->name, $customer->email, $customer->phone, $customer->country, $customer->is_active ? 'Yes' : 'No', $customer->orders_count, $customer->created_at?->toDateTimeString()]);
            }
            fclose($out);
        }, 'gio-iptv-customers-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function bulkStatus(Request $request)
    {
        $data = $request->validate([
            'customer_ids' => ['required', 'array', 'min:1'],
            'customer_ids.*' => ['integer', 'exists:users,id'],
            'is_active' => ['required', 'boolean'],
        ]);

        $updated = User::where('role', 'customer')->whereIn('id', $data['customer_ids'])->update(['is_active' => (bool) $data['is_active']]);
        return back()->with('status', $updated . ' customer account(s) updated.');
    }

    public function search(Request $request)
    {
        $s = trim((string) $request->query('q'));
        if ($s === '') {
            return response()->json([]);
        }
        return response()->json(
            User::where('role', 'customer')
                ->where(fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"))
                ->limit(8)->get(['id', 'name', 'email'])
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:80'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'password' => Hash::make($data['password'] ?: Str::random(14)),
            'phone' => $data['phone'] ?? null,
            'country' => $data['country'] ?? null,
            'role' => 'customer',
        ]);

        return redirect()->route('admin.customers.show', $user)->with('status', 'Customer created.');
    }

    public function show(User $user)
    {
        abort_if($user->isAdmin(), 404);
        $orders = $user->orders()->with('plan')->latest()->get();
        $tickets = $user->tickets()->latest()->get();
        return view('admin.customers.show', compact('user', 'orders', 'tickets'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:80'],
            'new_password' => ['nullable', 'string', 'min:8'],
        ]);

        $user->fill([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'phone' => $data['phone'] ?? null,
            'country' => $data['country'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);
        if (! empty($data['new_password'])) {
            $user->password = Hash::make($data['new_password']);
        }
        $user->save();

        return back()->with('status', 'Customer updated.');
    }

    public function destroy(User $user)
    {
        abort_if($user->isAdmin(), 403);
        $user->delete();
        return redirect()->route('admin.customers.index')->with('status', 'Customer and their orders deleted.');
    }
}
