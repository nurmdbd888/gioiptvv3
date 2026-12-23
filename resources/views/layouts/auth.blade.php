<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-black flex flex-col items-center justify-start lg:justify-center px-4 py-12 relative overflow-x-hidden overflow-y-auto">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_50%_-10%,rgba(0,68,255,0.3),transparent_65%)]"></div>
    <div class="relative w-full max-w-md flex items-center justify-between mb-8"><a href="{{ route('home') }}">@include('partials.logo')</a>@include('partials.theme-toggle')</div>
    <div class="relative w-full max-w-md card-dark p-8 rounded-3xl">
        @yield('content')
    </div>
    <p class="relative mt-6 text-xs text-white/25"><a href="{{ route('home') }}" class="hover:text-white/60">&larr; Back to website</a></p>
</body>
</html>
