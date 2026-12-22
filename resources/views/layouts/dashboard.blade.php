<!DOCTYPE html>
<html lang="en">
<head>
    @php $noindex = true; @endphp
    @include('partials.head')
</head>
<body class="min-h-screen bg-[#080c18]">
@php
    $nav = [
        ['dashboard', 'Overview', 'layout-dashboard', 'dashboard'],
        ['dashboard.subscriptions', 'Subscriptions', 'tv', 'dashboard.subscriptions'],
        ['dashboard.tickets', 'Support', 'life-buoy', 'dashboard.tickets*'],
        ['dashboard.profile', 'Profile', 'user', 'dashboard.profile*'],
    ];
    $user = auth()->user();
@endphp
<aside class="hidden md:flex fixed inset-y-0 left-0 w-64 flex-col bg-[#0d1624] border-r border-[rgba(0,170,255,0.1)] z-30">
    <div class="px-5 py-4 border-b border-[rgba(0,170,255,0.08)] flex items-center justify-between"><a href="{{ route('home') }}">@include('partials.logo')</a>@include('partials.theme-toggle')</div>
    <nav class="flex-1 p-3 space-y-1">
        @foreach($nav as [$route, $label, $icon, $pattern])
            <a href="{{ route($route) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs($pattern) ? 'bg-[#0044ff]/20 text-[#30d0ff] border border-[#0044ff]/30' : 'text-[#4a6a90] hover:text-white hover:bg-white/5' }}">
                <x-dynamic-component :component="'icon.' . $icon" class="w-4 h-4" /> {{ $label }}
            </a>
        @endforeach
        @if($user->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-amber-400 hover:bg-white/5"><x-icon.settings class="w-4 h-4" /> Admin panel</a>
        @endif
    </nav>
    <div class="p-3 border-t border-[rgba(0,170,255,0.08)]">
        <div class="px-2 py-2 flex items-center gap-2">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#0044ff] to-[#00aaff] flex items-center justify-center text-white text-xs font-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <div class="min-w-0"><p class="text-white text-xs font-semibold truncate">{{ $user->name }}</p><p class="text-[#2a4060] text-xs truncate">{{ $user->email }}</p></div>
        </div>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button class="flex items-center gap-2 w-full px-3 py-2 text-sm text-[#4a6a90] hover:text-red-400 rounded-lg hover:bg-red-400/5"><x-icon.log-out class="w-4 h-4" /> Sign out</button>
        </form>
    </div>
</aside>

<header class="md:hidden sticky top-0 z-30 h-14 bg-[#0d1624] border-b border-[rgba(0,170,255,0.1)] flex items-center justify-between px-4">
    <a href="{{ route('home') }}">@include('partials.logo')</a>
    <div class="flex items-center gap-3">@include('partials.theme-toggle')<form method="POST" action="{{ route('logout') }}">@csrf<button class="text-[#4a6a90]"><x-icon.log-out class="w-5 h-5" /></button></form></div>
</header>

<div class="md:ml-64 pb-24 md:pb-0">
    <main class="p-4 md:p-8 max-w-5xl">
        @include('partials.flash')
        @yield('content')
    </main>
</div>

<nav class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-[#0d1624] border-t border-[rgba(0,170,255,0.1)] grid grid-cols-4">
    @foreach($nav as [$route, $label, $icon, $pattern])
        <a href="{{ route($route) }}" class="flex flex-col items-center gap-1 py-2.5 text-[10px] {{ request()->routeIs($pattern) ? 'text-[#30d0ff]' : 'text-[#4a6a90]' }}">
            <x-dynamic-component :component="'icon.' . $icon" class="w-5 h-5" />{{ $label }}
        </a>
    @endforeach
</nav>
@include('partials.tracking')
@stack('scripts')
</body>
</html>
