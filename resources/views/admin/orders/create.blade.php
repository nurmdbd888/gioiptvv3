@extends('layouts.admin')
@section('title', 'New order')

@section('content')
@php
    $order = new \App\Models\Order();
    $plansJs = $plans->map(fn ($p) => ['id' => $p->id, 'price' => $p->price])->values();
    $preJs = $preUser ? $preUser->only('id', 'name', 'email') : null;
@endphp
<script>
window.orderForm = function (plans, pre, searchUrl, startPlan) {
    return {
        mode: 'existing', q: pre ? pre.name + ' — ' + pre.email : '', userId: pre ? pre.id : '', results: [],
        planId: startPlan || '', price: '',
        init() { if (this.planId) { this.pickPlan(Number(this.planId), true); } },
        search() {
            if (!this.q.trim()) { this.results = []; return; }
            fetch(searchUrl + '?q=' + encodeURIComponent(this.q), { headers: { 'Accept': 'application/json' } })
                .then(r => r.json()).then(d => this.results = d);
        },
        pick(c) { this.userId = c.id; this.q = c.name + ' — ' + c.email; this.results = []; },
        pickPlan(id, keepPrice) {
            this.planId = id;
            const p = plans.find(x => x.id === id);
            if (p && !keepPrice) { this.price = p.price; }
        },
    };
};
</script>

<a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 text-sm text-[#4a6a90] hover:text-white mb-4"><x-icon.arrow-left class="w-4 h-4" /> Orders</a>
<h1 class="text-2xl font-black text-white mb-6">New order</h1>

<form method="POST" action="{{ route('admin.orders.store') }}" class="max-w-3xl space-y-5"
      x-data="orderForm(@js($plansJs), @js($preJs), @js(route('admin.customers.search')), @js(old('plan_id')))">
    @csrf
    <input type="hidden" name="customer_mode" :value="mode">
    <input type="hidden" name="user_id" :value="userId">
    <input type="hidden" name="plan_id" :value="planId">

    <div class="card-dark p-6">
        <h3 class="text-white font-bold mb-4">1 · Customer</h3>
        <div class="flex gap-2 mb-4">
            <button type="button" x-on:click="mode = 'existing'" class="px-4 py-2 rounded-lg text-sm font-medium" :class="mode === 'existing' ? 'bg-[#0044ff] text-white' : 'border border-white/10 text-[#4a6a90]'">Existing customer</button>
            <button type="button" x-on:click="mode = 'new'" class="px-4 py-2 rounded-lg text-sm font-medium" :class="mode === 'new' ? 'bg-[#0044ff] text-white' : 'border border-white/10 text-[#4a6a90]'">New customer</button>
        </div>
        <div x-show="mode === 'existing'">
            <input x-model="q" x-on:input.debounce.300ms="userId = ''; search()" class="input-dark" placeholder="Search by name or email…" autocomplete="off">
            <div x-show="results.length" class="mt-2 rounded-xl border border-[rgba(0,170,255,0.15)] bg-[#080c18] overflow-hidden">
                <template x-for="c in results" :key="c.id">
                    <button type="button" x-on:click="pick(c)" class="w-full text-left px-4 py-3 hover:bg-white/5 border-b border-white/5 last:border-0">
                        <p class="text-white text-sm font-medium" x-text="c.name"></p><p class="text-[#4a6a90] text-xs" x-text="c.email"></p>
                    </button>
                </template>
            </div>
            <p class="text-xs mt-2" :class="userId ? 'text-green-400' : 'text-[#2a4060]'" x-text="userId ? '✓ Customer selected' : 'Type to search, then pick a customer from the list'"></p>
        </div>
        <div x-show="mode === 'new'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><label class="label-dark">Full name *</label><input name="new_name" value="{{ old('new_name') }}" class="input-dark"></div>
            <div><label class="label-dark">Email *</label><input type="email" name="new_email" value="{{ old('new_email') }}" class="input-dark"></div>
            <div><label class="label-dark">Phone</label><input name="new_phone" value="{{ old('new_phone') }}" class="input-dark"></div>
            <div><label class="label-dark">Country</label><input name="new_country" value="{{ old('new_country') }}" class="input-dark"></div>
            <p class="sm:col-span-2 text-xs text-[#4a6a90]">A random password is set. The customer can use “Forgot password” to log in.</p>
        </div>
    </div>

    <div class="card-dark p-6">
        <h3 class="text-white font-bold mb-4">2 · Plan &amp; pricing</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5">
            @foreach($plans as $p)
                <button type="button" x-on:click="pickPlan({{ $p->id }})" class="text-left p-4 rounded-xl border transition"
                    :class="planId === {{ $p->id }} ? 'border-[#0044ff] bg-[#0044ff]/10' : 'border-[rgba(0,170,255,0.15)] hover:border-[rgba(0,170,255,0.35)]'">
                    <p class="text-white text-sm font-bold">{{ $p->name }}</p>
                    <p class="text-[#4a6a90] text-xs">${{ number_format($p->price, 2) }} · {{ $p->duration_months ? $p->duration_months . ' month' . ($p->duration_months > 1 ? 's' : '') : '24 hours' }}</p>
                </button>
            @endforeach
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
            <div><label class="label-dark">Price ($)</label><input name="price" x-model="price" type="number" step="0.01" min="0" class="input-dark"></div>
            <div><label class="label-dark">Devices</label><select name="devices" class="input-dark">@for($i = 1; $i <= 4; $i++)<option value="{{ $i }}" @selected(old('devices', 1) == $i)>{{ $i }}</option>@endfor</select></div>
            <div><label class="label-dark">Status</label><select name="status" class="input-dark">@foreach(['active','trial','suspended'] as $s)<option value="{{ $s }}" @selected(old('status') === $s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
            <div><label class="label-dark">Start date</label><input type="date" name="start_date" value="{{ old('start_date') }}" class="input-dark"></div>
            <div><label class="label-dark">Expiry date</label><input type="date" name="expiry_date" value="{{ old('expiry_date') }}" class="input-dark"></div>
        </div>
        <p class="text-xs text-[#2a4060] mt-3">Leave dates empty to start now and expire automatically based on the plan.</p>
    </div>

    <div class="card-dark p-6">
        <h3 class="text-white font-bold mb-4">3 · Credentials <span class="text-[#4a6a90] font-normal text-sm">(optional, can be added later)</span></h3>
        @include('admin.orders._credentials-fields')
    </div>

    <label class="card-dark p-5 flex items-start gap-3 cursor-pointer">
        <input type="checkbox" name="send_email" value="1" class="mt-1 accent-[#0044ff]">
        <span><span class="block text-white text-sm font-semibold">Email the credentials right after creating the order</span><span class="text-[#4a6a90] text-xs">Needs ZeptoMail configured in Settings.</span></span>
    </label>

    <div class="flex gap-3"><button class="btn-primary">Create order</button><a href="{{ route('admin.orders.index') }}" class="btn-ghost">Cancel</a></div>
</form>
@endsection
