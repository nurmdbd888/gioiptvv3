@extends('layouts.app')

@section('content')
@php
    $stats = [['50K+','Active subscribers'],['10K+','Live channels'],['150+','Countries'],['99.9%','Uptime']];
    $features = [
        ['globe','Global content','Channels from 150+ countries. Sports, news, movies and kids in every language.'],
        ['zap','Instant activation','Order now, stream in minutes. Credentials land in your inbox automatically.'],
        ['shield','Rock-solid stability','Redundant servers and anti-freeze technology. No buffering during the big match.'],
        ['clock','24/7 support','Real people on live chat, WhatsApp and tickets, around the clock.'],
        ['headphones','Any device','Smart TV, Firestick, Android, iPhone, MAG box, PC. One subscription, every screen.'],
        ['star','4K Ultra HD','Television the way it was meant to be seen. Crystal clear 4K on supported channels.'],
    ];
    $reviews = [
        ['The picture quality is unreal. I tried five IPTV services before this and nothing comes close.', 'Ahmed R.', 'Bangladesh'],
        ['Fourteen months straight and not a single dropout during a football match. Very reliable.', 'James L.', 'United Kingdom'],
        ['Set up took three minutes. The 4K channels on my Samsung TV look better than cable.', 'Maria S.', 'Spain'],
    ];
    $faqs = [
        ['What is IPTV and how does it work?', 'IPTV delivers live TV over your internet connection instead of cable or satellite. You receive an M3U link or Xtream credentials that work in any IPTV app.'],
        ['Which devices are supported?', 'Smart TVs, Amazon Firestick, Android phones and boxes, iPhone and iPad, MAG boxes, Windows and Mac.'],
        ['How fast do I get my credentials?', 'Credentials are emailed as soon as your order is activated, usually within minutes.'],
        ['Can I try before buying?', 'Yes, there is a 24 hour trial so you can test the channels and quality first.'],
        ['What internet speed do I need?', 'About 10 Mbps for HD and 25 Mbps for 4K. Most home broadband connections are fine.'],
        ['Can I watch on several devices at once?', 'Yes. Choose 1 to 4 simultaneous connections when you order.'],
        ['What happens when my subscription ends?', 'You get reminder emails 7, 3 and 1 day before expiry, and you can renew from your dashboard.'],
    ];
@endphp

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => $site['site_name'] ?? 'GIO IPTV',
    'url' => url('/'),
    'logo' => asset('favicon.ico'),
    'description' => $seo['description'] ?? null,
    'contactPoint' => !empty($site['support_email']) ? [['@type' => 'ContactPoint', 'email' => $site['support_email'], 'contactType' => 'customer support']] : null,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => $site['site_name'] ?? 'GIO IPTV',
    'url' => url('/'),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endpush

{{-- HERO --}}
<section class="relative min-h-[92vh] flex flex-col items-center justify-center overflow-hidden bg-black" @if(!empty($hero['image'])) style="background-image: linear-gradient(rgba(0,0,0,.58),rgba(0,0,0,.78)), url('{{ asset(ltrim($hero['image'], '/')) }}'); background-size: cover; background-position: center;" @endif>
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_50%_-20%,rgba(0,68,255,0.35),transparent_70%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_80%_80%,rgba(0,170,255,0.12),transparent_60%)]"></div>
        <div class="absolute inset-0 opacity-[0.03]" style="background-image:linear-gradient(rgba(255,255,255,.5) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.5) 1px,transparent 1px);background-size:80px 80px"></div>
    </div>
    <div class="relative z-10 max-w-6xl mx-auto px-6 text-center pt-20 pb-16">
        <div class="inline-flex items-center gap-2.5 px-5 py-2 rounded-full border border-white/10 bg-white/5 backdrop-blur mb-8">
            <span class="relative flex w-2 h-2"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span><span class="relative inline-flex rounded-full w-2 h-2 bg-green-500"></span></span>
            <span class="text-white/70 text-sm">{{ $hero['eyebrow'] }}</span>
        </div>
        <h1 class="text-5xl sm:text-7xl lg:text-8xl font-black text-white leading-[0.95] tracking-tight mb-6">
            @php $heroLines = preg_split('/\r\n|\r|\n/', $hero['title']); @endphp
            @foreach($heroLines as $line)
                @if($loop->last)<span class="gradient-text">{{ $line }}</span>@else{{ $line }}<br>@endif
            @endforeach
        </h1>
        <p class="text-xl sm:text-2xl text-white/40 max-w-2xl mx-auto leading-relaxed mb-12 font-light">
            {{ $hero['subtitle'] }}
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="#pricing" class="btn-primary !px-10 !py-5 !text-lg"><x-icon.zap class="w-5 h-5" /> {{ $hero['primary_cta'] }}</a>
            <a href="{{ route('register') }}" class="btn-ghost !px-10 !py-5 !text-lg">{{ $hero['secondary_cta'] }}</a>
        </div>
    </div>
    <div class="relative z-10 w-full border-t border-white/5 bg-white/[0.02] backdrop-blur">
        <div class="max-w-4xl mx-auto px-6 py-6 grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($stats as [$v, $l])
                <div class="text-center"><div class="text-2xl font-black text-white mb-1">{{ $v }}</div><div class="text-white/30 text-xs uppercase tracking-widest">{{ $l }}</div></div>
            @endforeach
        </div>
    </div>
</section>

{{-- FEATURES --}}
<section class="py-28 bg-black">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <p class="text-[#0044ff] text-sm font-bold uppercase tracking-[4px] mb-4">Why {{ $site['site_name'] ?? 'GIO IPTV' }}</p>
            <h2 class="text-4xl sm:text-6xl font-black text-white mb-5 tracking-tight">Built for the<br><span class="gradient-text-blue">demanding viewer.</span></h2>
            <p class="text-white/40 text-xl max-w-xl mx-auto font-light">Every feature designed around one goal: the perfect stream, every time.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($features as [$icon, $title, $desc])
                <div class="group p-8 rounded-3xl border border-white/5 bg-white/[0.02] hover:bg-white/[0.05] hover:border-white/10 transition duration-300">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#0044ff]/20 to-[#00aaff]/20 border border-[#0044ff]/20 flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <x-dynamic-component :component="'icon.' . $icon" class="w-6 h-6 text-[#30d0ff]" />
                    </div>
                    <h3 class="text-white font-bold text-xl mb-3">{{ $title }}</h3>
                    <p class="text-white/40 leading-relaxed text-sm">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- PRICING --}}
<section id="pricing" class="py-28 bg-[#030308] relative overflow-hidden scroll-mt-16">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_50%_0%,rgba(0,68,255,0.15),transparent_60%)]"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="text-center mb-14">
            <p class="text-[#0044ff] text-sm font-bold uppercase tracking-[4px] mb-4">Pricing</p>
            <h2 class="text-4xl sm:text-6xl font-black text-white mb-5 tracking-tight">Your plan,<br><span class="gradient-text-blue">your way.</span></h2>
            <p class="text-white/40 text-xl font-light">Choose server quality, duration and number of devices.</p>
        </div>
        @include('partials.pricing-selector')
    </div>
</section>

{{-- HOW IT WORKS --}}
<section class="py-28 bg-black">
    <div class="max-w-5xl mx-auto px-6">
        <div class="text-center mb-16">
            <p class="text-[#0044ff] text-sm font-bold uppercase tracking-[4px] mb-4">Setup</p>
            <h2 class="text-4xl sm:text-5xl font-black text-white tracking-tight">Up and running in<br>under 3 minutes.</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @foreach([['01','Choose your plan','Pick server quality, duration and connections above.'],['02','Place your order','Create your account and complete your order.'],['03','Start streaming','Get your credentials by email, open any IPTV app and paste them in.']] as [$n,$t,$d])
                <div class="text-center">
                    <div class="w-28 h-28 rounded-full bg-gradient-to-br from-[#0044ff]/20 to-[#00aaff]/20 border border-[#0044ff]/30 flex items-center justify-center mx-auto mb-7"><span class="text-3xl font-black text-white">{{ $n }}</span></div>
                    <h3 class="text-white font-bold text-xl mb-3">{{ $t }}</h3>
                    <p class="text-white/40 text-sm leading-relaxed">{{ $d }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- DEVICES --}}
<section class="py-24 bg-[#030308]">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <p class="text-[#0044ff] text-sm font-bold uppercase tracking-[4px] mb-4">Compatibility</p>
        <h2 class="text-4xl font-black text-white mb-3 tracking-tight">Works everywhere.</h2>
        <p class="text-white/40 mb-14">Every device you own. One subscription.</p>
        <div class="grid grid-cols-3 md:grid-cols-6 gap-4">
            @foreach([['📺','Smart TV'],['🔥','Firestick'],['📱','Android'],['📲','iPhone'],['📡','MAG box'],['💻','PC / Mac']] as [$e,$l])
                <div class="p-5 rounded-2xl border border-white/5 bg-white/[0.02] hover:bg-white/[0.05] transition"><div class="text-4xl mb-3">{{ $e }}</div><div class="text-white/40 text-xs font-medium">{{ $l }}</div></div>
            @endforeach
        </div>
    </div>
</section>

{{-- REVIEWS --}}
<section class="py-28 bg-black">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-14">
            <p class="text-[#0044ff] text-sm font-bold uppercase tracking-[4px] mb-4">Reviews</p>
            <h2 class="text-4xl sm:text-5xl font-black text-white tracking-tight">Loved by streamers<br>worldwide.</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($reviews as [$q, $n, $c])
                <div class="p-8 rounded-3xl border border-white/5 bg-white/[0.02]">
                    <div class="flex gap-1 mb-6 text-amber-400">@for($i = 0; $i < 5; $i++)<x-icon.star class="w-4 h-4 fill-amber-400" />@endfor</div>
                    <p class="text-white/80 leading-relaxed mb-8 font-light">“{{ $q }}”</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#0044ff] to-[#00aaff] flex items-center justify-center text-white font-black text-sm">{{ $n[0] }}</div>
                        <div><p class="text-white text-sm font-semibold">{{ $n }}</p><p class="text-white/40 text-xs">{{ $c }}</p></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="py-28 bg-[#030308]">
    <div class="max-w-3xl mx-auto px-6">
        <div class="text-center mb-14">
            <p class="text-[#0044ff] text-sm font-bold uppercase tracking-[4px] mb-4">FAQ</p>
            <h2 class="text-4xl sm:text-5xl font-black text-white tracking-tight">Questions answered.</h2>
        </div>
        <div class="space-y-3">
            @foreach($faqs as [$q, $a])
                <details class="group border border-white/5 rounded-2xl bg-white/[0.02] overflow-hidden">
                    <summary class="flex items-center justify-between p-6 cursor-pointer">
                        <span class="text-white font-semibold pr-6">{{ $q }}</span>
                        <x-icon.chevron-down class="w-5 h-5 text-white/30 flex-shrink-0 group-open:rotate-180 transition-transform" />
                    </summary>
                    <p class="px-6 pb-6 text-white/50 leading-relaxed">{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-36 bg-black relative overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_50%_50%,rgba(0,68,255,0.2),transparent_70%)]"></div>
    <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
        <h2 class="text-5xl sm:text-7xl font-black text-white mb-6 tracking-tight leading-tight">Ready to cut<br><span class="gradient-text-blue">the cable?</span></h2>
        <p class="text-white/40 text-xl mb-12 font-light">Join thousands of households who already made the switch.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="#pricing" class="btn-primary !px-12 !py-5 !text-lg">View plans</a>
            <a href="{{ route('register') }}" class="btn-ghost !px-12 !py-5 !text-lg">Start free trial</a>
        </div>
    </div>
</section>
@endsection
