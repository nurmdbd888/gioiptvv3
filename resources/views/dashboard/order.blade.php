@extends('layouts.dashboard')
@section('title', 'Order ' . $order->order_ref)

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center justify-between mb-5 print:hidden">
        <a href="{{ route('dashboard.subscriptions') }}" class="inline-flex items-center gap-2 text-sm text-[#4a6a90] hover:text-white"><x-icon.arrow-left class="w-4 h-4" /> Subscriptions</a>
        <button type="button" class="btn-outline !py-2" onclick="window.print()"><x-icon.clipboard-list class="w-4 h-4" /> Print receipt</button>
    </div>

    <div class="card-dark p-6 print:bg-white print:text-black">
        <div class="flex items-start justify-between gap-4 border-b border-white/10 print:border-gray-200 pb-5 mb-5">
            <div>
                <p class="font-mono text-xs text-[#30d0ff] print:text-blue-700">{{ $order->order_ref }}</p>
                <h1 class="text-2xl font-black text-white print:text-black mt-1">{{ $order->plan->name }}</h1>
                <p class="text-[#4a6a90] print:text-gray-600 text-sm mt-1">{{ $order->devices }} device{{ $order->devices > 1 ? 's' : '' }}</p>
            </div>
            <span class="badge badge-{{ $order->effective_status === 'pending' ? 'trial' : $order->effective_status }}">{{ ucfirst($order->effective_status) }}</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 gap-5 text-sm">
            <div><p class="text-[#4a6a90] print:text-gray-500 text-xs">Order date</p><p class="text-white print:text-black mt-1">{{ $order->created_at->format('d M Y') }}</p></div>
            <div><p class="text-[#4a6a90] print:text-gray-500 text-xs">Price</p><p class="text-white print:text-black mt-1">${{ number_format($order->price, 2) }}</p></div>
            <div><p class="text-[#4a6a90] print:text-gray-500 text-xs">Payment</p><p class="text-white print:text-black mt-1">{{ ucfirst($order->payment_status) }}</p></div>
            <div><p class="text-[#4a6a90] print:text-gray-500 text-xs">Start date</p><p class="text-white print:text-black mt-1">{{ $order->start_date->format('d M Y') }}</p></div>
            <div><p class="text-[#4a6a90] print:text-gray-500 text-xs">Expiry date</p><p class="text-white print:text-black mt-1">{{ $order->expiry_date->format('d M Y') }}</p></div>
            <div><p class="text-[#4a6a90] print:text-gray-500 text-xs">Provider</p><p class="text-white print:text-black mt-1">{{ $order->payment_provider ?: '—' }}</p></div>
        </div>

        @if($order->payment_reference)
            <div class="mt-6 p-4 rounded-xl bg-white/[0.03] print:bg-gray-100"><p class="text-[#4a6a90] print:text-gray-500 text-xs">Payment reference</p><p class="text-white print:text-black font-mono text-sm mt-1 break-all">{{ $order->payment_reference }}</p></div>
        @endif

        @if($order->status === 'pending')
            <div class="mt-6 p-4 rounded-xl border border-amber-400/20 bg-amber-400/5 print:hidden">
                <p class="text-amber-300 font-bold text-sm">Payment verification pending</p>
                <p class="text-[#8ab4d4] text-xs mt-1">Your subscription will activate after the payment is verified.</p>
                <form method="POST" action="{{ route('dashboard.payment-reference', $order) }}" class="flex gap-2 mt-3">
                    @csrf
                    <input name="payment_reference" value="{{ $order->payment_reference }}" required maxlength="190" class="input-dark flex-1 !py-2 text-sm" placeholder="Transaction ID or payment reference">
                    <button class="btn-outline !py-2">Submit</button>
                </form>
            </div>
        @elseif($order->hasCredentials())
            <div class="mt-6 print:hidden"><a href="{{ route('dashboard.credentials', $order) }}" class="btn-primary">View streaming credentials</a></div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<style>@media print { body { background: #fff !important; } aside, header, nav, .print\:hidden { display: none !important; } .md\:ml-64 { margin-left: 0 !important; } main { max-width: none !important; padding: 0 !important; } }</style>
@endpush
