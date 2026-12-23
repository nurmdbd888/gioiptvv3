@extends('layouts.dashboard')
@section('title', 'My account')

@section('content')
@php
    $hour = now()->hour;
    $greet = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
@endphp
<h1 class="text-2xl md:text-3xl font-black text-white mb-1">{{ $greet }}, {{ explode(' ', auth()->user()->name)[0] }}</h1>
<p class="text-[#4a6a90] text-sm mb-8">Here is what is happening with your subscriptions.</p>

<div class="grid grid-cols-3 gap-3 md:gap-4 mb-8">
    <div class="card-dark p-4 text-center"><p class="text-2xl md:text-3xl font-black text-white">{{ $active->count() }}</p><p class="text-[#4a6a90] text-xs mt-1">Active</p></div>
    <div class="card-dark p-4 text-center"><p class="text-2xl md:text-3xl font-black text-white">{{ $orders->count() }}</p><p class="text-[#4a6a90] text-xs mt-1">Total orders</p></div>
    <div class="card-dark p-4 text-center"><p class="text-2xl md:text-3xl font-black text-white">{{ $openTickets }}</p><p class="text-[#4a6a90] text-xs mt-1">Open tickets</p></div>
</div>

@if($active->isEmpty())
    <div class="card-dark p-10 text-center">
        <x-icon.tv class="w-12 h-12 text-[#1e3050] mx-auto mb-4" />
        @if($pending->isNotEmpty())
            <p class="text-white font-bold mb-1">Payment confirmation pending</p>
            <p class="text-[#4a6a90] text-sm mb-6">We received your order. Your subscription will activate after payment is verified.</p>
        @else
            <p class="text-white font-bold mb-1">No active subscription</p>
            <p class="text-[#4a6a90] text-sm mb-6">Pick a plan and you will be streaming within minutes.</p>
            <a href="{{ route('home') }}#pricing" class="btn-primary">View plans</a>
        @endif
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($active as $o)
            <div class="card-dark p-5 flex items-center gap-5">
                <x-countdown :order="$o" :size="96" />
                <div class="flex-1 min-w-0">
                    <p class="font-mono text-xs text-[#30d0ff]">{{ $o->order_ref }}</p>
                    <p class="text-white font-bold truncate">{{ $o->plan->name }}</p>
                    <p class="text-[#4a6a90] text-xs mb-3">{{ $o->devices }} device{{ $o->devices > 1 ? 's' : '' }} · expires {{ $o->expiry_date->format('d M Y') }}</p>
                    <a href="{{ route('dashboard.credentials', $o) }}" class="btn-outline !py-2 !px-4 !text-xs">View credentials</a>
                </div>
            </div>
        @endforeach
    </div>
@endif

@if($pending->isNotEmpty() && $active->isNotEmpty())
    <div class="card-dark p-5 mt-5 border border-amber-400/20">
        <p class="text-amber-400 font-bold">{{ $pending->count() }} order{{ $pending->count() > 1 ? 's' : '' }} awaiting payment confirmation</p>
        <p class="text-[#4a6a90] text-sm mt-1">Your active subscription remains available. New paid orders activate after payment verification.</p>
        <a href="{{ route('dashboard.subscriptions') }}" class="text-[#30d0ff] text-sm inline-block mt-3 hover:underline">View order status →</a>
    </div>
@endif
@endsection
