@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-black text-white">Dashboard</h1>
    <a href="{{ route('admin.orders.create') }}" class="btn-primary !py-2"><x-icon.plus class="w-4 h-4" /> New order</a>
</div>

@php
    $cards = [
        ['Total orders', $stats['orders'], 'shopping-cart', 'text-[#30d0ff]'],
        ['Pending payment', $stats['pending'], 'credit-card', 'text-amber-400'],
        ['Active', $stats['active'], 'trending-up', 'text-green-400'],
        ['Expiring (7d)', $stats['expiring'], 'clock', 'text-amber-400'],
        ['Expired', $stats['expired'], 'triangle-alert', 'text-red-400'],
        ['Customers', $stats['customers'], 'users', 'text-purple-400'],
        ['Revenue (month)', '$' . number_format($stats['month_revenue'], 2), 'credit-card', 'text-green-400'],
        ['Published posts', $stats['published_posts'], 'file-text', 'text-[#30d0ff]'],
    ];
@endphp
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
    @foreach($cards as [$label, $value, $icon, $color])
        <div class="card-dark p-4">
            <x-dynamic-component :component="'icon.' . $icon" class="w-5 h-5 mb-2 {{ $color }}" />
            <p class="text-2xl font-black text-white">{{ $value }}</p>
            <p class="text-[#4a6a90] text-xs mt-0.5">{{ $label }}</p>
        </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="card-dark overflow-hidden">
        <div class="p-5 border-b border-white/5 flex items-center justify-between">
            <div><h3 class="text-white font-bold text-sm">Payment verification</h3><p class="text-[#4a6a90] text-xs mt-1">{{ $stats['payment_submitted'] }} reference{{ $stats['payment_submitted'] === 1 ? '' : 's' }} awaiting review.</p></div>
            <x-icon.credit-card class="w-5 h-5 text-amber-400" />
        </div>
        <div class="p-4 space-y-3">
            @forelse($paymentQueue as $o)
                <a href="{{ route('admin.orders.show', $o) }}" class="block rounded-lg p-3 bg-white/[0.03] hover:bg-white/[0.06]">
                    <div class="flex justify-between gap-2"><span class="text-[#30d0ff] font-mono text-xs">{{ $o->order_ref }}</span><span class="text-amber-400 text-xs">Review</span></div>
                    <p class="text-white text-xs mt-1">{{ $o->user->name }}</p><p class="text-[#4a6a90] text-xs truncate">{{ $o->payment_reference }}</p>
                </a>
            @empty
                <p class="text-[#4a6a90] text-sm py-4 text-center">No submitted payments waiting.</p>
            @endforelse
        </div>
    </div>
    <div class="card-dark overflow-hidden">
        <div class="p-5 border-b border-white/5 flex items-center justify-between"><div><h3 class="text-white font-bold text-sm">Pending orders</h3><p class="text-[#4a6a90] text-xs mt-1">Orders without a payment reference.</p></div><x-icon.clock class="w-5 h-5 text-[#30d0ff]" /></div>
        <div class="p-4 space-y-3">
            @forelse($pendingQueue as $o)
                <a href="{{ route('admin.orders.show', $o) }}" class="flex items-center justify-between gap-2 rounded-lg p-3 bg-white/[0.03] hover:bg-white/[0.06]"><span><span class="text-[#30d0ff] font-mono text-xs">{{ $o->order_ref }}</span><span class="block text-white text-xs mt-1">{{ $o->user->name }}</span></span><span class="text-[#4a6a90] text-xs">{{ $o->plan->name }}</span></a>
            @empty
                <p class="text-[#4a6a90] text-sm py-4 text-center">No pending orders.</p>
            @endforelse
        </div>
    </div>
    <div class="card-dark overflow-hidden">
        <div class="p-5 border-b border-white/5 flex items-center justify-between"><div><h3 class="text-white font-bold text-sm">Support queue</h3><p class="text-[#4a6a90] text-xs mt-1">Open and in-progress tickets.</p></div><x-icon.life-buoy class="w-5 h-5 text-purple-400" /></div>
        <div class="p-4 space-y-3">
            @forelse($ticketQueue as $ticket)
                <a href="{{ route('admin.tickets.show', $ticket) }}" class="flex items-center justify-between gap-2 rounded-lg p-3 bg-white/[0.03] hover:bg-white/[0.06]"><span><span class="text-purple-300 font-mono text-xs">{{ $ticket->ticket_ref }}</span><span class="block text-white text-xs mt-1 truncate max-w-[170px]">{{ $ticket->subject }}</span></span><span class="badge badge-{{ $ticket->status === 'open' ? 'trial' : 'active' }}">{{ $ticket->status }}</span></a>
            @empty
                <p class="text-[#4a6a90] text-sm py-4 text-center">No open tickets.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="card-dark p-5"><h3 class="text-white font-bold text-sm mb-4">Orders per month</h3><div class="h-56"><canvas id="ordersChart"></canvas></div></div>
    <div class="card-dark p-5"><h3 class="text-white font-bold text-sm mb-4">Revenue</h3><div class="h-56"><canvas id="revenueChart"></canvas></div></div>
</div>

<div class="card-dark p-5 mb-8">
    <div class="flex items-center justify-between mb-4">
        <div><h3 class="text-white font-bold">Control center</h3><p class="text-[#4a6a90] text-xs mt-1">Manage every operational area from one place.</p></div>
        <x-icon.settings class="w-5 h-5 text-[#30d0ff]" />
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2">
        @foreach([
            ['admin.orders.index', 'Orders', 'shopping-cart'],
            ['admin.customers.index', 'Customers', 'users'],
            ['admin.plans.index', 'Plans', 'layers'],
            ['admin.blog.index', 'Blog', 'file-text'],
            ['admin.seo', 'SEO', 'globe'],
            ['admin.tickets.index', 'Tickets', 'life-buoy'],
        ] as [$route, $label, $icon])
            <a href="{{ route($route) }}" class="flex items-center gap-2 rounded-lg border border-[rgba(0,170,255,0.1)] px-3 py-3 text-xs font-semibold text-[#8ab4d4] hover:text-white hover:border-[rgba(0,170,255,0.35)] hover:bg-white/5"><x-dynamic-component :component="'icon.' . $icon" class="w-4 h-4 text-[#30d0ff]" />{{ $label }}</a>
        @endforeach
    </div>
</div>

<div class="card-dark overflow-hidden">
    <div class="flex items-center justify-between p-5 border-b border-[rgba(0,170,255,0.08)]">
        <h3 class="text-white font-bold">Recent orders</h3>
        <a href="{{ route('admin.orders.index') }}" class="text-[#30d0ff] text-sm hover:underline">View all →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="border-b border-white/5"><th class="th">Ref</th><th class="th">Customer</th><th class="th">Plan</th><th class="th">Status</th><th class="th">Payment</th><th class="th">Expiry</th><th class="th">Sent</th><th class="th"></th></tr></thead>
            <tbody>
            @forelse($recent as $o)
                <tr class="border-b border-white/[0.03] hover:bg-white/[0.02]">
                    <td class="td font-mono text-xs text-[#30d0ff]">{{ $o->order_ref }}</td>
                    <td class="td"><p class="text-white text-xs font-medium">{{ $o->user->name }}</p><p class="text-[#2a4060] text-xs">{{ $o->user->email }}</p></td>
                    <td class="td text-[#8ab4d4] text-xs">{{ $o->plan->name }}</td>
                    <td class="td"><span class="badge badge-{{ $o->effective_status }}">{{ $o->effective_status }}</span></td>
                    <td class="td text-xs {{ $o->payment_status === 'paid' ? 'text-green-400' : 'text-amber-400' }}">{{ ucfirst($o->payment_status) }}</td>
                    <td class="td text-xs text-[#4a6a90]">{{ $o->expiry_date->format('d M Y') }}</td>
                    <td class="td text-xs {{ $o->credentials_sent ? 'text-green-400' : 'text-[#2a4060]' }}">{{ $o->credentials_sent ? '✓ Sent' : '—' }}</td>
                    <td class="td"><a href="{{ route('admin.orders.show', $o) }}" class="btn-ghost !px-3 !py-2 !text-xs !rounded-lg whitespace-nowrap"><x-icon.pencil class="w-3.5 h-3.5" /> Edit</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="td text-center text-[#4a6a90] py-8">No orders yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/chart.umd.js') }}"></script>
<script>
(function () {
    const grid = 'rgba(0,170,255,0.06)', tick = '#4a6a90';
    const opts = { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
        scales: { x: { grid: { color: grid }, ticks: { color: tick } }, y: { beginAtZero: true, grid: { color: grid }, ticks: { color: tick } } } };
    new Chart(document.getElementById('ordersChart'), { type: 'bar',
        data: { labels: @json($labels), datasets: [{ data: @json($orderCounts), backgroundColor: '#0044ff', borderRadius: 6 }] }, options: opts });
    new Chart(document.getElementById('revenueChart'), { type: 'line',
        data: { labels: @json($labels), datasets: [{ data: @json($revenue), borderColor: '#00aaff', backgroundColor: 'rgba(0,170,255,0.1)', fill: true, tension: 0.35 }] }, options: opts });
})();
</script>
@endpush
