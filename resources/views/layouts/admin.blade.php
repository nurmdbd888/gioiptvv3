<!DOCTYPE html>
<html lang="en">
<head>
    @php $noindex = true; @endphp
    @include('partials.head')
</head>
<body class="min-h-screen bg-[#080c18]" x-data="{ side: false }">
@php
    $unread = \App\Models\AdminNotification::where('is_read', false)->count();
    $sections = [
        'Main' => [
            ['admin.dashboard', 'Dashboard', 'layout-dashboard', 'admin.dashboard'],
            ['admin.orders.index', 'Orders', 'shopping-cart', 'admin.orders.*'],
            ['admin.customers.index', 'Customers', 'users', 'admin.customers.*'],
            ['admin.plans.index', 'Plans', 'layers', 'admin.plans.*'],
        ],
        'Content' => [
            ['admin.blog.index', 'Blog', 'file-text', 'admin.blog.*'],
            ['admin.seo', 'SEO manager', 'globe', 'admin.seo*'],
        ],
        'Support' => [
            ['admin.tickets.index', 'Tickets', 'life-buoy', 'admin.tickets.*'],
            ['admin.notifications', 'Notifications', 'bell', 'admin.notifications*'],
            ['admin.mail.index', 'Mail', 'mail', 'admin.mail.*'],
        ],
        'System' => [
            ['admin.import', 'Import data', 'upload', 'admin.import*'],
            ['admin.settings', 'Settings', 'settings', 'admin.settings*'],
            ['admin.system-health', 'System health', 'shield', 'admin.system-health*'],
        ],
    ];
    $me = auth()->user();
@endphp

{{-- desktop sidebar --}}
<aside class="hidden md:flex fixed inset-y-0 left-0 w-64 flex-col bg-[#0d1624] border-r border-[rgba(0,170,255,0.1)] z-30">
    @include('partials.admin-sidebar')
</aside>

{{-- mobile sidebar --}}
<div x-show="side" x-cloak class="md:hidden fixed inset-0 z-40 bg-black/60" x-on:click="side = false">
    <aside class="w-64 h-full flex flex-col bg-[#0d1624] border-r border-[rgba(0,170,255,0.1)]" x-on:click.stop>
        @include('partials.admin-sidebar')
    </aside>
</div>

<div class="md:ml-64 min-h-screen flex flex-col">
    <header class="h-14 bg-[#0d1624] border-b border-[rgba(0,170,255,0.08)] flex items-center justify-between px-4 md:px-6 sticky top-0 z-20">
        <button class="md:hidden text-[#4a6a90]" x-on:click="side = true" aria-label="Menu"><x-icon.menu class="w-5 h-5" /></button>
        <p class="hidden md:block text-sm text-[#4a6a90]">@yield('title')</p>
        <div class="flex items-center gap-4">
            @include('partials.theme-toggle')
            <a href="{{ route('admin.notifications') }}" class="relative text-[#4a6a90] hover:text-white">
                <x-icon.bell class="w-5 h-5" />
                @if($unread)<span class="absolute -top-1.5 -right-1.5 min-w-[16px] h-4 px-1 rounded-full bg-[#0044ff] text-white text-[10px] font-bold flex items-center justify-center">{{ $unread }}</span>@endif
            </a>
            <a href="{{ route('home') }}" target="_blank" class="text-xs text-[#4a6a90] hover:text-white">View site →</a>
        </div>
    </header>
    <main class="flex-1 p-4 md:p-6">
        @include('partials.flash')
        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
