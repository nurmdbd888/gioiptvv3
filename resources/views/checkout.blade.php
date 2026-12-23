@extends('layouts.auth')
@section('title', 'Checkout')

@section('content')
<div class="flex items-start justify-between gap-4 mb-1">
    <div>
        <h1 class="text-2xl font-black text-white">Complete your order</h1>
        <p class="text-[#4a6a90] text-sm mt-1">Review your plan, create your account, and submit your subscription securely.</p>
    </div>
    <span class="hidden sm:inline-flex items-center gap-1.5 text-[10px] uppercase tracking-wider text-green-300 bg-green-500/10 border border-green-500/20 rounded-full px-2.5 py-1">Secure checkout</span>
</div>
@include('partials.flash')

<div class="card-dark p-4 mb-5 border border-[#30d0ff]/20">
    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="text-white font-bold">{{ $plan->name }}</p>
            <p class="text-[#4a6a90] text-xs mt-1">{{ $devices }} {{ $devices === 1 ? 'device' : 'devices' }} &middot; {{ $isTrial ? '24-hour free trial' : $months . ' months' }}</p>
        </div>
        <div class="text-right"><p class="text-2xl font-black text-white">{{ $price > 0 ? '$' . number_format($price, 2) : 'FREE' }}</p><p class="text-[#4a6a90] text-[10px] uppercase tracking-wider">{{ $paymentCurrency }}</p></div>
    </div>
</div>

@if(!$isTrial && ($paymentInstructions || $paymentContact))
    <div class="card-dark p-4 mb-5 border border-[#30d0ff]/20">
        <p class="text-white font-bold text-sm">Payment via {{ $paymentProvider }}</p>
        @if($paymentInstructions)<p class="text-[#8ab4d4] text-sm mt-2 whitespace-pre-line">{{ $paymentInstructions }}</p>@endif
        @if($paymentContact)<p class="text-[#30d0ff] text-xs mt-3">Payment support: {{ $paymentContact }}</p>@endif
    </div>
@elseif(!$isTrial)
    <div class="card-dark p-4 mb-5 border border-amber-400/20 bg-amber-400/5">
        <p class="text-amber-200 font-bold text-sm">Payment instructions coming soon</p>
        <p class="text-[#8ab4d4] text-xs mt-1">You can still submit your order request. The payment instructions and support contact will be shown here once configured by the administrator.</p>
    </div>
@endif

@if(!$isTrial)
    <div class="mb-5 p-4 rounded-xl bg-blue-500/5 border border-blue-500/15">
        <p class="text-white text-sm font-bold">How payment works</p>
        <ol class="list-decimal list-inside text-[#8ab4d4] text-xs space-y-1 mt-2">
            <li>Submit this order request.</li><li>Complete payment using the configured payment instructions.</li><li>Send the transaction ID from your customer dashboard.</li><li>We verify payment and activate your subscription.</li>
        </ol>
    </div>
@endif

<form method="POST" action="{{ route('checkout') }}" class="space-y-4">
    @csrf
    <input type="hidden" name="plan_id" value="{{ $plan->id }}"><input type="hidden" name="devices" value="{{ $devices }}">
    @if($customer)
        <div class="p-3 rounded-xl bg-white/[0.03] border border-white/10"><p class="text-white text-sm font-semibold">Ordering as {{ $customer->name }}</p><p class="text-[#4a6a90] text-xs mt-1">{{ $customer->email }} &middot; Your new order will appear in your dashboard.</p></div>
        <input type="hidden" name="name" value="{{ $customer->name }}"><input type="hidden" name="email" value="{{ $customer->email }}">
    @else
        <div><label class="label-dark">Full name</label><input name="name" value="{{ old('name') }}" required autocomplete="name" class="input-dark"></div>
        <div><label class="label-dark">Email</label><input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="input-dark"></div>
    @endif
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3"><div><label class="label-dark">Phone</label><input name="phone" value="{{ old('phone', $customer?->phone) }}" autocomplete="tel" class="input-dark"></div><div><label class="label-dark">Country</label><input name="country" value="{{ old('country', $customer?->country) }}" autocomplete="country-name" class="input-dark"></div></div>
    @unless($customer)
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3"><div><label class="label-dark">Password</label><input type="password" name="password" required minlength="8" autocomplete="new-password" class="input-dark"></div><div><label class="label-dark">Confirm password</label><input type="password" name="password_confirmation" required autocomplete="new-password" class="input-dark"></div></div>
    @endunless
    <label class="flex gap-2 items-start text-xs text-[#8ab4d4]"><input type="checkbox" name="terms" value="1" required class="mt-0.5"> I agree to the subscription terms and understand that paid orders require payment confirmation before activation.</label>
    <button class="btn-primary w-full !py-3.5">{{ $isTrial ? 'Start free trial' : 'Submit order request' }} <span aria-hidden="true">&rarr;</span></button>
</form>
@unless($customer)<p class="text-center text-sm text-[#4a6a90] mt-6">Already have an account? <a href="{{ route('login') }}" class="text-[#30d0ff] hover:underline">Sign in first</a></p>@endunless
@endsection
