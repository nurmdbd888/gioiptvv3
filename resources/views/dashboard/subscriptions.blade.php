@extends('layouts.dashboard')
@section('title', 'Subscriptions')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-black text-white">Subscriptions</h1>
    <a href="{{ route('home') }}#pricing" class="btn-primary !py-2">New plan</a>
</div>
@forelse($orders as $o)
    <div class="card-dark p-5 mb-3 flex items-center gap-5">
        <x-countdown :order="$o" :size="72" :text="false" />
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 flex-wrap mb-1">
                <span class="font-mono text-xs text-[#30d0ff]">{{ $o->order_ref }}</span>
                <span class="badge badge-{{ $o->is_expired && in_array($o->status, ['active','trial']) ? 'expired' : ($o->status === 'pending' ? 'trial' : $o->status) }}">{{ $o->is_expired && in_array($o->status, ['active','trial']) ? 'expired' : $o->status }}</span>
            </div>
            <p class="text-white font-semibold">{{ $o->plan->name }}</p>
            <p class="text-[#4a6a90] text-xs">{{ $o->devices }} device{{ $o->devices > 1 ? 's' : '' }} · {{ $o->countdown_label }} · {{ $o->expiry_date->format('d M Y') }}</p>
            @if($o->status === 'pending')
                <p class="text-amber-400 text-xs mt-1">Payment is awaiting confirmation. Your subscription will activate after payment is verified.</p>
                @if($o->payment_reference)
                    <p class="text-[#8ab4d4] text-xs mt-1">Reference submitted: <span class="font-mono">{{ $o->payment_reference }}</span></p>
                @endif
            @endif
        </div>
        <a href="{{ route('dashboard.order', $o) }}" class="btn-ghost !py-2 !px-3 !text-xs flex-shrink-0">Details</a>
        @if($o->status === 'pending')
            <form method="POST" action="{{ route('dashboard.payment-reference', $o) }}" class="flex items-center gap-2 flex-shrink-0">
                @csrf
                <input name="payment_reference" value="{{ $o->payment_reference }}" required maxlength="190" class="input-dark !w-44 !py-2 !text-xs" placeholder="Transaction ID">
                <button class="btn-outline !py-2 !px-3 !text-xs">Submit</button>
            </form>
        @else
            <a href="{{ route('dashboard.credentials', $o) }}" class="btn-outline !py-2 !px-4 !text-xs flex-shrink-0">Credentials</a>
        @endif
    </div>
@empty
    <div class="card-dark p-10 text-center text-[#4a6a90]">You have no orders yet.</div>
@endforelse
@endsection
