@extends('layouts.dashboard')
@section('title', 'Credentials')

@section('content')
<a href="{{ route('dashboard.subscriptions') }}" class="inline-flex items-center gap-2 text-sm text-[#4a6a90] hover:text-white mb-5"><x-icon.arrow-left class="w-4 h-4" /> Subscriptions</a>

<div x-data="{ copied: null, copy(t, k) { navigator.clipboard.writeText(t); this.copied = k; setTimeout(() => this.copied = null, 1800); } }" class="max-w-2xl">
    <div class="card-dark p-6 mb-4 flex items-center gap-5 bg-gradient-to-br from-[#0a1428] to-[#0c2248]">
        <x-countdown :order="$order" :size="84" :text="false" />
        <div>
            <p class="font-mono text-xs text-[#30d0ff]">{{ $order->order_ref }}</p>
            <h1 class="text-white text-xl font-black">{{ $order->plan->name }}</h1>
            <p class="text-[#4a6a90] text-xs">{{ $order->devices }} device{{ $order->devices > 1 ? 's' : '' }} · {{ $order->countdown_label }} · {{ $order->expiry_date->format('d M Y') }}</p>
        </div>
    </div>

    @include('partials.credential-blocks', ['order' => $order])

    @unless($order->hasCredentials())
        <div class="card-dark p-10 text-center text-[#4a6a90] mb-4">Your credentials have not been assigned yet. Open a support ticket if this takes longer than expected.</div>
    @endunless

    <div class="flex flex-wrap gap-3 mt-2">
        @if($order->hasCredentials())
            <form method="POST" action="{{ route('dashboard.credentials.resend', $order) }}">@csrf
                <button class="btn-outline"><x-icon.mail class="w-4 h-4" /> Email me these</button>
            </form>
            <button type="button" class="btn-ghost" x-on:click="copy(@js(url('/credentials/' . $order->share_token)), 'share')">
                <x-icon.share-2 class="w-4 h-4" /> <span x-show="copied !== 'share'">Copy share link</span><span x-show="copied === 'share'" x-cloak class="text-green-400">Link copied ✓</span>
            </button>
            <button type="button" class="btn-ghost" x-on:click="window.print()"><x-icon.clipboard-list class="w-4 h-4" /> Print</button>
        @endif
    </div>
</div>
@endsection
