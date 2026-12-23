@extends('layouts.admin')
@section('title', 'System health')
@section('content')
<div class="flex items-center justify-between mb-6"><div><h1 class="text-2xl font-black text-white">System health</h1><p class="text-[#4a6a90] text-sm mt-1">Configuration and deployment checks for GIO IPTV.</p></div><a href="{{ route('admin.settings') }}" class="btn-outline !py-2"><x-icon.settings class="w-4 h-4" /> Settings</a></div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
@foreach($checks as $check)
    <div class="card-dark p-5 border border-{{ $check['status'] === 'ok' ? 'green' : ($check['status'] === 'error' ? 'red' : 'amber') }}-400/20"><div class="flex items-center justify-between gap-3"><h2 class="text-white font-bold">{{ $check['label'] }}</h2><span class="badge {{ $check['status'] === 'ok' ? 'badge-active' : ($check['status'] === 'error' ? 'badge-expired' : 'badge-trial') }}">{{ ucfirst($check['status']) }}</span></div><p class="text-[#8ab4d4] text-sm mt-3">{{ $check['detail'] }}</p></div>
@endforeach
</div>
<div class="card-dark p-5 mt-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
        <div><p class="text-white font-bold">Deployment & database updates</p><p class="text-[#4a6a90] text-sm mt-2 max-w-2xl">After pulling new code from GitHub in cPanel, run pending Laravel migrations here. This also clears and rebuilds the application configuration and view caches.</p></div>
        <form method="POST" action="{{ route('admin.system-health.migrate') }}" onsubmit="return confirm('Run pending database migrations and refresh application caches?');" class="shrink-0">
            @csrf
            <input type="hidden" name="confirmation" value="MIGRATE">
            <button class="btn-primary !py-2.5" type="submit"><x-icon.refresh-cw class="w-4 h-4" /> Run migrations</button>
        </form>
    </div>
    <p class="text-[#4a6a90] text-xs mt-4">Before going live, set APP_ENV=production, keep APP_DEBUG=false, configure HTTPS, set the ZeptoMail sender, and select a payment gateway.</p>
</div>
@endsection
