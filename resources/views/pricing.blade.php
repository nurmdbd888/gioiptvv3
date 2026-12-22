@extends('layouts.app')

@section('content')
<section class="py-24 bg-[#030308] min-h-screen relative overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_50%_0%,rgba(0,68,255,0.15),transparent_60%)]"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="text-center mb-14">
            <p class="text-[#0044ff] text-sm font-bold uppercase tracking-[4px] mb-4">Pricing</p>
            <h1 class="text-4xl sm:text-6xl font-black text-white mb-5 tracking-tight">Your plan, <span class="gradient-text-blue">your way.</span></h1>
            <p class="text-white/40 text-xl font-light">Choose server quality, duration and number of devices.</p>
        </div>
        @include('partials.pricing-selector')
    </div>
</section>
@endsection
