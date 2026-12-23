@extends('layouts.admin')
@section('title', $order->order_ref)

@section('content')
<div x-data="{ copied: false, credentialsOpen: false, copy(t) { navigator.clipboard.writeText(t); this.copied = true; setTimeout(() => this.copied = false, 1800); } }" x-on:keydown.escape.window="credentialsOpen = false">
<div class="flex items-center justify-between flex-wrap gap-3 mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.orders.index') }}" class="text-[#4a6a90] hover:text-white"><x-icon.arrow-left class="w-5 h-5" /></a>
        <div>
        <h1 class="text-xl font-black text-white">{{ $order->order_ref }} <span class="badge badge-{{ $order->effective_status === 'pending' ? 'trial' : $order->effective_status }} align-middle ml-1">{{ $order->effective_status }}</span></h1>
            <p class="text-[#4a6a90] text-sm"><a href="{{ route('admin.customers.show', $order->user) }}" class="hover:text-[#30d0ff]">{{ $order->user->name }}</a> · {{ $order->user->email }}</p>
        </div>
    </div>
    <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" onsubmit="return confirm('Delete this order permanently?')">@csrf @method('DELETE')
        <button class="btn-ghost !py-2 hover:!text-red-400"><x-icon.trash-2 class="w-4 h-4" /> Delete</button>
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="lg:col-span-2 space-y-5">
        @csrf @method('PUT')
        <div class="card-dark p-6">
            <h3 class="text-white font-bold mb-4">Order details</h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div><label class="label-dark">Status</label><select name="status" class="input-dark">@foreach(['pending','active','trial','expired','suspended','cancelled','completed'] as $s)<option value="{{ $s }}" @selected(old('status', $order->status) === $s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
                <div><label class="label-dark">Price ($)</label><input name="price" type="number" step="0.01" min="0" value="{{ old('price', $order->price) }}" class="input-dark"></div>
                <div><label class="label-dark">Devices</label><select name="devices" class="input-dark">@for($i = 1; $i <= 4; $i++)<option value="{{ $i }}" @selected(old('devices', $order->devices) == $i)>{{ $i }}</option>@endfor</select></div>
                <div><label class="label-dark">Expiry date</label><input name="expiry_date" type="date" value="{{ old('expiry_date', $order->expiry_date->format('Y-m-d')) }}" class="input-dark"></div>
                <div><label class="label-dark">Payment status</label><select name="payment_status" class="input-dark">@foreach(['unpaid','paid','failed','refunded'] as $s)<option value="{{ $s }}" @selected(old('payment_status', $order->payment_status) === $s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
                <div><label class="label-dark">Payment provider</label><input name="payment_provider" value="{{ old('payment_provider', $order->payment_provider) }}" class="input-dark" placeholder="Manual / Stripe"></div>
                <div class="sm:col-span-2"><label class="label-dark">Payment reference</label><input name="payment_reference" value="{{ old('payment_reference', $order->payment_reference) }}" class="input-dark" placeholder="Transaction ID or note"></div>
            </div>
        </div>
        <button class="btn-primary">Save changes</button>
    </form>
    @if($order->status === 'pending' && $order->payment_status !== 'paid')
        <form method="POST" action="{{ route('admin.orders.mark-paid', $order) }}" class="inline-block mt-3" onsubmit="return confirm('Mark this payment as paid and activate the order?')">@csrf<button class="btn-outline">Mark paid &amp; activate</button></form>
    @endif

    <div class="space-y-5">
        <div class="card-dark p-6 flex flex-col items-center text-center">
            <x-countdown :order="$order" :size="120" />
            <div class="mt-4 w-full pt-4 border-t border-white/5 grid grid-cols-2 gap-3 text-xs text-left">
                <div><p class="text-[#2a4060]">Started</p><p class="text-[#8ab4d4]">{{ $order->start_date->format('d M Y') }}</p></div>
                <div><p class="text-[#2a4060]">Expires</p><p class="text-[#8ab4d4]">{{ $order->expiry_date->format('d M Y') }}</p></div>
                <div><p class="text-[#2a4060]">Plan</p><p class="text-[#8ab4d4]">{{ $order->plan->name }}</p></div>
                <div><p class="text-[#2a4060]">Price</p><p class="text-[#8ab4d4]">${{ number_format($order->price, 2) }}</p></div>
            </div>
        </div>

        <div class="card-dark p-5">
            <h3 class="text-white font-bold text-sm mb-3">Email credentials</h3>
            @if($order->credentials_sent)<p class="text-green-400 text-xs mb-3">✓ Last sent {{ optional($order->credentials_sent_at)->format('d M Y H:i') }}</p>@endif
            <p class="text-[#4a6a90] text-xs mb-3">Add or update the streaming details, then send them in one step.</p>
            <button type="button" class="btn-primary w-full !py-2.5" x-on:click="credentialsOpen = true" aria-haspopup="dialog" :aria-expanded="credentialsOpen.toString()"><x-icon.send class="w-4 h-4" /> {{ $order->credentials_sent ? 'Resend credentials' : 'Send credentials' }}</button>
        </div>

        <div class="card-dark p-5">
            <h3 class="text-white font-bold text-sm mb-3">Quick renew</h3>
            <div class="grid grid-cols-2 gap-2">
                @foreach([1 => '1 month', 3 => '3 months', 6 => '6 months', 12 => '1 year'] as $m => $l)
                    <form method="POST" action="{{ route('admin.orders.renew', $order) }}">@csrf<input type="hidden" name="months" value="{{ $m }}">
                        <button class="btn-outline w-full !py-2.5 !text-xs"><x-icon.refresh-cw class="w-3 h-3" /> +{{ $l }}</button>
                    </form>
                @endforeach
            </div>
        </div>

        @if($order->renewals->count())
            <div class="card-dark p-5">
                <h3 class="text-white font-bold text-sm mb-3">Renewal history</h3>
                <div class="space-y-2">
                    @foreach($order->renewals as $r)
                        <div class="flex items-center justify-between text-xs"><span class="text-[#4a6a90]">+{{ $r->added_months }} mo</span><span class="text-green-400">→ {{ $r->new_expiry->format('d M Y') }}</span><span class="text-[#2a4060]">{{ $r->created_at->format('d M y') }}</span></div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="card-dark p-5">
            <h3 class="text-white font-bold text-sm mb-1">Public credentials link</h3>
            <p class="text-[#4a6a90] text-xs mb-3">The customer needs no login to open it.</p>
            <div class="flex gap-2">
                <button type="button" class="btn-outline !py-2 !px-3 !text-xs flex-1" x-on:click="copy(@js(url('/credentials/' . $order->share_token)))"><span x-show="!copied">Copy link</span><span x-show="copied" x-cloak>Copied ✓</span></button>
                <a href="{{ url('/credentials/' . $order->share_token) }}" target="_blank" class="btn-ghost !py-2 !px-3 !text-xs"><x-icon.external-link class="w-3.5 h-3.5" /> Preview</a>
            </div>
        </div>
    </div>
</div>

<div x-show="credentialsOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 credential-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="credential-modal-title" x-on:click.self="credentialsOpen = false">
    <div class="card-dark w-full max-w-2xl max-h-[90vh] overflow-y-auto p-6 shadow-2xl" x-transition>
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <h2 id="credential-modal-title" class="text-xl font-black text-white">Send stream credentials</h2>
                <p class="text-[#4a6a90] text-sm mt-1">These details will be saved to the order and emailed to {{ $order->user->email }}.</p>
            </div>
            <button type="button" class="btn-ghost !p-2" x-on:click="credentialsOpen = false" aria-label="Close credential editor"><x-icon.x class="w-4 h-4" /></button>
        </div>
        <form method="POST" action="{{ route('admin.orders.send', $order) }}" class="space-y-5">
            @csrf
            @include('admin.orders._credentials-fields')
            <div class="flex flex-col-reverse sm:flex-row gap-3 sm:justify-end pt-2 border-t border-white/5">
                <button type="button" class="btn-ghost" x-on:click="credentialsOpen = false">Cancel</button>
                <button type="submit" class="btn-primary"><x-icon.send class="w-4 h-4" /> Save &amp; send credentials</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
