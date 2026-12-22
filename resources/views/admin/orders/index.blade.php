@extends('layouts.admin')
@section('title', 'Orders')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-black text-white">Orders <span class="text-[#4a6a90] font-normal text-lg">({{ $orders->total() }})</span></h1>
    <div class="flex items-center gap-2"><a href="{{ route('admin.orders.export', request()->query()) }}" class="btn-outline !py-2"><x-icon.share-2 class="w-4 h-4" /> Export CSV</a><a href="{{ route('admin.orders.create') }}" class="btn-primary !py-2"><x-icon.plus class="w-4 h-4" /> New order</a></div>
</div>

<form method="GET" class="flex flex-wrap gap-3 mb-5">
    <input name="search" value="{{ request('search') }}" placeholder="Search ref, name, email…" class="input-dark !w-64 !py-2">
    <select name="status" class="input-dark !w-auto !py-2" onchange="this.form.submit()">
        <option value="">All statuses</option>
        @foreach(['pending','active','trial','expired','suspended','cancelled','completed'] as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>@endforeach
    </select>
    <select name="payment_status" class="input-dark !w-auto !py-2" onchange="this.form.submit()">
        <option value="">All payments</option>
        @foreach(['unpaid','paid','failed','refunded'] as $payment)<option value="{{ $payment }}" @selected(request('payment_status') === $payment)>{{ ucfirst($payment) }}</option>@endforeach
    </select>
    <select name="expiring" class="input-dark !w-auto !py-2" onchange="this.form.submit()">
        <option value="">Any expiry</option>
        <option value="7" @selected(request('expiring') === '7')>Expiring in 7 days</option>
        <option value="30" @selected(request('expiring') === '30')>Expiring in 30 days</option>
    </select>
    <button class="btn-ghost !py-2">Filter</button>
</form>

<form id="bulk-order-form" method="POST" action="{{ route('admin.orders.bulk-update') }}" class="card-dark p-3 mb-5 flex flex-wrap items-center gap-3">
    @csrf
    <span class="text-[#8ab4d4] text-sm font-semibold">Bulk action</span>
    <select name="status" class="input-dark !w-auto !py-2"><option value="">Choose status…</option>@foreach(['pending','active','trial','suspended','cancelled','completed'] as $s)<option value="{{ $s }}">Set {{ ucfirst($s) }}</option>@endforeach</select>
    <button class="btn-outline !py-2" onclick="return confirm('Apply this status to all selected orders?')">Apply to selected</button>
    <span class="text-[#4a6a90] text-xs">Select orders using the checkboxes below.</span>
</form>

<div class="card-dark overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="border-b border-white/5"><th class="th"><input type="checkbox" onchange="document.querySelectorAll('.order-select').forEach(c => c.checked = this.checked)"></th><th class="th">Order</th><th class="th">Customer</th><th class="th">Plan</th><th class="th">Status</th><th class="th">Payment</th><th class="th">Expiry</th><th class="th">Credentials</th><th class="th"></th></tr></thead>
            <tbody>
            @forelse($orders as $o)
                @php $tone = ['red' => 'text-red-400', 'orange' => 'text-orange-400 font-bold', 'amber' => 'text-amber-400', 'green' => 'text-green-400', 'gray' => 'text-slate-400'][$o->getTone()]; @endphp
                <tr class="border-b border-white/[0.03] hover:bg-white/[0.02]">
                    <td class="td"><input type="checkbox" class="order-select" name="order_ids[]" value="{{ $o->id }}" form="bulk-order-form"></td>
                    <td class="td font-mono text-xs text-[#30d0ff]">{{ $o->order_ref }}</td>
                    <td class="td"><p class="text-white text-xs font-medium">{{ $o->user->name }}</p><p class="text-[#2a4060] text-xs">{{ $o->user->email }}</p></td>
                    <td class="td text-[#8ab4d4] text-xs">{{ $o->plan->name }} · {{ $o->devices }}d</td>
                    <td class="td"><span class="badge badge-{{ $o->effective_status === 'pending' ? 'trial' : $o->effective_status }}">{{ $o->effective_status }}</span></td>
                    <td class="td"><span class="text-xs {{ $o->payment_status === 'paid' ? 'text-green-400' : ($o->payment_status === 'failed' ? 'text-red-400' : 'text-amber-400') }}">{{ ucfirst($o->payment_status) }}</span></td>
                    <td class="td text-xs {{ $tone }}">{{ $o->expiry_date->format('d M Y') }}</td>
                    <td class="td">
                        @if($o->credentials_sent)<span class="text-xs text-green-400">✓ Sent</span>
                        @else
                            <form method="POST" action="{{ route('admin.orders.send', $o) }}">@csrf<button class="text-xs text-[#30d0ff] hover:underline inline-flex items-center gap-1"><x-icon.send class="w-3 h-3" />Send</button></form>
                        @endif
                    </td>
                    <td class="td"><a href="{{ route('admin.orders.show', $o) }}" class="btn-ghost !px-3 !py-2 !text-xs !rounded-lg whitespace-nowrap"><x-icon.pencil class="w-3.5 h-3.5" /> Edit</a></td>
                </tr>
            @empty
                <tr><td colspan="9" class="td text-center text-[#4a6a90] py-10">No orders found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div>
@endsection
