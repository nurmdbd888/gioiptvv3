@extends('layouts.auth')
@section('title', 'Maintenance')

@section('content')
<h1 class="text-2xl font-black text-white mb-1">Application maintenance</h1>
<p class="text-[#4a6a90] text-sm mb-6">Standalone deployment health checks and safe database updates.</p>
@include('partials.flash')

@if(!$unlocked)
    <div class="p-4 rounded-xl bg-amber-400/5 border border-amber-400/20 mb-5"><p class="text-amber-200 text-sm font-bold">Protected maintenance area</p><p class="text-[#8ab4d4] text-xs mt-1">Enter the MAINTENANCE_TOKEN configured in your environment file. Access expires after 30 minutes.</p></div>
    <form method="POST" action="{{ route('maintenance.unlock') }}" class="space-y-4">
        @csrf
        <div><label class="label-dark">Maintenance token</label><input type="password" name="token" required autocomplete="off" class="input-dark" placeholder="Enter your private token"></div>
        <button class="btn-primary w-full">Unlock maintenance</button>
    </form>
@else
    <div class="flex flex-col sm:flex-row gap-3 mb-5">
        <form method="POST" action="{{ route('maintenance.migrate') }}" onsubmit="return confirm('Run all pending database migrations?');" class="flex-1">@csrf<button class="btn-primary w-full !py-2.5"><x-icon.refresh-cw class="w-4 h-4" /> Run migrations</button></form>
        <form method="POST" action="{{ route('maintenance.clear-caches') }}" class="flex-1">@csrf<button class="btn-outline w-full !py-2.5">Clear caches</button></form>
    </div>
    <div class="space-y-3">
        @foreach($checks as $check)
            <div class="p-3 rounded-xl bg-white/[0.03] border border-white/10 flex items-center justify-between gap-3"><div><p class="text-white text-sm font-semibold">{{ $check['label'] }}</p><p class="text-[#4a6a90] text-xs mt-0.5">{{ $check['detail'] }}</p></div><span class="badge {{ $check['status'] === 'ok' ? 'badge-active' : 'badge-expired' }}">{{ strtoupper($check['status']) }}</span></div>
        @endforeach
    </div>
@endif
@endsection
