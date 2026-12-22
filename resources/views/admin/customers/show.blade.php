@extends('layouts.admin')
@section('title', $user->name)

@section('content')
<div class="flex items-center justify-between flex-wrap gap-3 mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.customers.index') }}" class="text-[#4a6a90] hover:text-white"><x-icon.arrow-left class="w-5 h-5" /></a>
        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[#0044ff] to-[#00aaff] flex items-center justify-center text-white text-lg font-black">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        <div><h1 class="text-xl font-black text-white">{{ $user->name }}</h1><p class="text-[#4a6a90] text-sm">{{ $user->email }} · joined {{ $user->created_at->format('d M Y') }}</p></div>
    </div>
    <a href="{{ route('admin.orders.create', ['user' => $user->id]) }}" class="btn-primary !py-2"><x-icon.plus class="w-4 h-4" /> New order</a>
</div>

<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    @foreach([['Orders', $orders->count()], ['Total spend', '$' . number_format($orders->sum('price'), 2)], ['Active', $orders->filter(fn ($o) => $o->effective_status === 'active')->count()], ['Tickets', $tickets->count()]] as [$l, $v])
        <div class="card-dark p-4 text-center"><p class="text-2xl font-black text-white">{{ $v }}</p><p class="text-[#4a6a90] text-xs mt-1">{{ $l }}</p></div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="card-dark overflow-hidden">
            <div class="px-5 py-4 border-b border-white/5"><h3 class="text-white font-bold">Orders</h3></div>
            @forelse($orders as $o)
                <div class="px-5 py-4 flex items-center gap-4 border-b border-white/[0.03] last:border-0">
                    <x-countdown :order="$o" :size="56" :text="false" />
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2"><span class="font-mono text-xs text-[#30d0ff]">{{ $o->order_ref }}</span><span class="badge badge-{{ $o->effective_status }}">{{ $o->effective_status }}</span></div>
                        <p class="text-white text-sm truncate">{{ $o->plan->name }}</p><p class="text-[#4a6a90] text-xs">Expires {{ $o->expiry_date->format('d M Y') }}</p>
                    </div>
                    <a href="{{ route('admin.orders.show', $o) }}" class="btn-ghost !px-3 !py-2 !text-xs !rounded-lg whitespace-nowrap"><x-icon.pencil class="w-3.5 h-3.5" /> Edit</a>
                </div>
            @empty
                <p class="px-5 py-8 text-center text-[#4a6a90] text-sm">No orders yet.</p>
            @endforelse
        </div>
        <div class="card-dark overflow-hidden">
            <div class="px-5 py-4 border-b border-white/5"><h3 class="text-white font-bold">Support tickets</h3></div>
            @forelse($tickets as $t)
                <div class="px-5 py-3 border-b border-white/[0.03] last:border-0 flex items-center gap-3">
                    <span class="font-mono text-xs text-[#2a4060]">{{ $t->ticket_ref }}</span>
                    <a href="{{ route('admin.tickets.show', $t) }}" class="text-white text-sm hover:text-[#30d0ff] flex-1 truncate">{{ $t->subject }}</a>
                    <span class="badge badge-{{ $t->status }}">{{ str_replace('_', ' ', $t->status) }}</span>
                </div>
            @empty
                <p class="px-5 py-8 text-center text-[#4a6a90] text-sm">No tickets.</p>
            @endforelse
        </div>
    </div>

    <div class="space-y-6">
        <form method="POST" action="{{ route('admin.customers.update', $user) }}" class="card-dark p-5 space-y-4">
            @csrf @method('PUT')
            <h3 class="text-white font-bold">Edit customer</h3>
            <div><label class="label-dark">Name</label><input name="name" value="{{ old('name', $user->name) }}" required class="input-dark"></div>
            <div><label class="label-dark">Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required class="input-dark"></div>
            <div><label class="label-dark">Phone</label><input name="phone" value="{{ old('phone', $user->phone) }}" class="input-dark"></div>
            <div><label class="label-dark">Country</label><input name="country" value="{{ old('country', $user->country) }}" class="input-dark"></div>
            <div><label class="label-dark">Set new password (optional)</label><input name="new_password" minlength="8" class="input-dark"></div>
            <label class="flex items-center gap-2 text-sm text-[#8ab4d4]"><input type="checkbox" name="is_active" value="1" @checked($user->is_active) class="accent-[#0044ff]"> Account active (can log in)</label>
            <button class="btn-primary w-full !py-2.5">Save</button>
        </form>
        <form method="POST" action="{{ route('admin.customers.destroy', $user) }}" onsubmit="return confirm('Delete this customer and ALL their orders and tickets?')">@csrf @method('DELETE')
            <button class="btn-ghost w-full !py-2.5 hover:!text-red-400"><x-icon.trash-2 class="w-4 h-4" /> Delete customer</button>
        </form>
    </div>
</div>
@endsection
