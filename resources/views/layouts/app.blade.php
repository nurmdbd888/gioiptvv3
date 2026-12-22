<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head')
    @stack('head')
</head>
<body class="min-h-screen bg-black">
@php $siteName = $site['site_name'] ?? 'GIO IPTV'; @endphp
<header x-data="{ open: false }" class="fixed top-0 inset-x-0 z-50 border-b border-white/5 bg-black/70 backdrop-blur-xl">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center">@include('partials.logo')</a>
        <nav class="hidden md:flex items-center gap-8 text-sm text-white/60">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <a href="{{ route('home') }}#pricing" class="hover:text-white transition">Pricing</a>
            <a href="{{ route('blog') }}" class="hover:text-white transition">Blog</a>
        </nav>
        <div class="hidden md:flex items-center gap-3">
            @include('partials.theme-toggle')
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="btn-primary !py-2">{{ auth()->user()->isAdmin() ? 'Admin panel' : 'My account' }}</a>
            @else
                <a href="{{ route('login') }}" class="text-sm text-white/60 hover:text-white px-3">Sign in</a>
                <a href="{{ route('register') }}" class="btn-primary !py-2">Get started</a>
            @endauth
        </div>
        <button class="md:hidden text-white/70" x-on:click="open = !open" aria-label="Menu">
            <span x-show="!open"><x-icon.menu class="w-6 h-6" /></span>
            <span x-show="open" x-cloak><x-icon.x class="w-6 h-6" /></span>
        </button>
    </div>
    <div x-show="open" x-cloak class="md:hidden border-t border-white/5 bg-black px-6 py-4 space-y-3 text-sm">
        <div class="flex items-center justify-between pb-2 border-b border-white/5"><span class="text-white/40">Appearance</span>@include('partials.theme-toggle')</div>
        <a href="{{ route('home') }}" class="block text-white/70">Home</a>
        <a href="{{ route('home') }}#pricing" class="block text-white/70">Pricing</a>
        <a href="{{ route('blog') }}" class="block text-white/70">Blog</a>
        @auth
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="block text-[#30d0ff] font-semibold">My account</a>
        @else
            <a href="{{ route('login') }}" class="block text-white/70">Sign in</a>
            <a href="{{ route('register') }}" class="block text-[#30d0ff] font-semibold">Get started</a>
        @endauth
    </div>
</header>

<main class="pt-16">
    @yield('content')
</main>

<footer class="border-t border-white/5 bg-black py-14">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-10">
        <div class="md:col-span-2">
            @include('partials.logo')
            <p class="text-white/40 text-sm mt-4 max-w-sm leading-relaxed">{{ $site['site_tagline'] ?? 'Premium IPTV. 10,000+ channels in HD and 4K, on every screen you own.' }}</p>
        </div>
        <div>
            <p class="text-white text-sm font-bold mb-4">Explore</p>
            <ul class="space-y-2 text-sm text-white/40">
                <li><a href="{{ route('home') }}#pricing" class="hover:text-white">Pricing</a></li>
                <li><a href="{{ route('blog') }}" class="hover:text-white">Blog</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-white">Sign in</a></li>
            </ul>
        </div>
        <div>
            <p class="text-white text-sm font-bold mb-4">Support</p>
            <ul class="space-y-2 text-sm text-white/40">
                @if(!empty($site['support_email']))<li><a href="mailto:{{ $site['support_email'] }}" class="hover:text-white">{{ $site['support_email'] }}</a></li>@endif
                @if(!empty($site['support_whatsapp']))<li><a href="https://wa.me/{{ preg_replace('/\D/', '', $site['support_whatsapp']) }}" class="hover:text-white">WhatsApp</a></li>@endif
                <li><a href="{{ route('dashboard.tickets.create') }}" class="hover:text-white">Open a ticket</a></li>
            </ul>
        </div>
    </div>
    <p class="max-w-7xl mx-auto px-6 mt-12 pt-6 border-t border-white/5 text-xs text-white/25">{{ $site['footer_text'] ?? ('© ' . date('Y') . ' ' . $siteName . '. All rights reserved.') }}</p>
</footer>
@include('partials.tracking')
@stack('scripts')
</body>
</html>
