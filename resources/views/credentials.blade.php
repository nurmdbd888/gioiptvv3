<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-black flex flex-col items-center px-4 py-12">
@php
    $first = explode(' ', $order->user->name)[0];
    $rows = [];
@endphp
    <a href="{{ route('home') }}" class="mb-8">@include('partials.logo')</a>
    <div class="w-full max-w-lg" x-data="{ copied: null, copy(t, k) { navigator.clipboard.writeText(t); this.copied = k; setTimeout(() => this.copied = null, 1800); } }">
        <div class="card-dark p-6 mb-4 bg-gradient-to-br from-[#0a1428] to-[#0c2248]">
            <p class="text-[#30d0ff] text-sm font-bold mb-1">Hi {{ $first }}!</p>
            <h1 class="text-white text-2xl font-black mb-2">Your stream credentials</h1>
            <p class="text-xs text-[#4a6a90]">Order <span class="font-mono text-[#8ab4d4]">{{ $order->order_ref }}</span> · {{ $order->plan->name }} · {{ $order->devices }} device{{ $order->devices > 1 ? 's' : '' }}</p>
            <p class="text-sm font-bold mt-2 {{ $order->is_expired ? 'text-red-400' : 'text-green-400' }}">{{ $order->countdown_label }} · {{ $order->expiry_date->format('d M Y') }}</p>
        </div>

        @include('partials.credential-blocks', ['order' => $order])

        @unless($order->hasCredentials())
            <div class="card-dark p-10 text-center text-[#4a6a90]">Credentials are not assigned yet. Please contact support.</div>
        @endunless

        <p class="text-center text-[#2a4060] text-xs mt-6">This link is private. Only share it with your household.</p>
    </div>
@include('partials.tracking')
</body>
</html>
