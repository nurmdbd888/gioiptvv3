@extends('layouts.admin')
@section('title', 'Customers')

@section('content')
<div x-data="{ add: {{ $errors->any() ? 'true' : 'false' }} }">
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-black text-white">Customers <span class="text-[#4a6a90] font-normal text-lg">({{ $customers->total() }})</span></h1>
    <div class="flex items-center gap-2"><a href="{{ route('admin.customers.export', request()->query()) }}" class="btn-outline !py-2"><x-icon.share-2 class="w-4 h-4" /> Export CSV</a><button type="button" x-on:click="add = !add" class="btn-primary !py-2"><x-icon.plus class="w-4 h-4" /> New customer</button></div>
</div>

<form method="POST" action="{{ route('admin.customers.store') }}" x-show="add" x-cloak class="card-dark p-5 mb-5 grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
    @csrf
    <div><label class="label-dark">Name *</label><input name="name" value="{{ old('name') }}" required class="input-dark"></div>
    <div><label class="label-dark">Email *</label><input type="email" name="email" value="{{ old('email') }}" required class="input-dark"></div>
    <div><label class="label-dark">Phone</label><input name="phone" value="{{ old('phone') }}" class="input-dark"></div>
    <div><label class="label-dark">Country</label><input name="country" value="{{ old('country') }}" class="input-dark"></div>
    <button class="btn-primary !py-3">Create</button>
</form>

<form method="GET" class="mb-5"><input name="search" value="{{ request('search') }}" placeholder="Search name or email…" class="input-dark !w-72 !py-2"></form>

<form id="bulk-customer-form" method="POST" action="{{ route('admin.customers.bulk-status') }}" class="card-dark p-3 mb-5 flex flex-wrap items-center gap-3">
    @csrf
    <span class="text-[#8ab4d4] text-sm font-semibold">Bulk account action</span>
    <select name="is_active" class="input-dark !w-auto !py-2"><option value="">Choose action…</option><option value="1">Activate selected</option><option value="0">Suspend selected</option></select>
    <button class="btn-outline !py-2" onclick="return confirm('Apply this account status to all selected customers?')">Apply</button>
    <span class="text-[#4a6a90] text-xs">Select customers using the checkboxes below.</span>
</form>

<div class="card-dark overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="border-b border-white/5"><th class="th"><input type="checkbox" onchange="document.querySelectorAll('.customer-select').forEach(c => c.checked = this.checked)"></th><th class="th">Customer</th><th class="th">Phone</th><th class="th">Country</th><th class="th">Status</th><th class="th">Orders</th><th class="th">Joined</th><th class="th"></th></tr></thead>
            <tbody>
            @forelse($customers as $u)
                <tr class="border-b border-white/[0.03] hover:bg-white/[0.02]">
                    <td class="td"><input type="checkbox" class="customer-select" name="customer_ids[]" value="{{ $u->id }}" form="bulk-customer-form"></td>
                    <td class="td"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#0044ff] to-[#00aaff] flex items-center justify-center text-white text-xs font-bold">{{ strtoupper(substr($u->name, 0, 1)) }}</div><div><p class="text-white text-sm font-medium">{{ $u->name }}</p><p class="text-[#2a4060] text-xs">{{ $u->email }}</p></div></div></td>
                    <td class="td text-[#4a6a90] text-xs">{{ $u->phone ?: '—' }}</td>
                    <td class="td text-[#4a6a90] text-xs">{{ $u->country ?: '—' }}</td>
                    <td class="td"><span class="badge {{ $u->is_active ? 'badge-active' : 'badge-expired' }}">{{ $u->is_active ? 'Active' : 'Suspended' }}</span></td>
                    <td class="td text-white font-bold">{{ $u->orders_count }}</td>
                    <td class="td text-[#4a6a90] text-xs">{{ $u->created_at->format('d M Y') }}</td>
                    <td class="td"><a href="{{ route('admin.customers.show', $u) }}" class="text-xs text-[#30d0ff] hover:underline">View</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="td text-center text-[#4a6a90] py-10">No customers found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $customers->links() }}
</div>
</div>
@endsection
