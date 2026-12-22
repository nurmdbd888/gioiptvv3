@extends('layouts.dashboard')
@section('title', 'Support')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-black text-white">Support tickets</h1>
    <a href="{{ route('dashboard.tickets.create') }}" class="btn-primary !py-2"><x-icon.plus class="w-4 h-4" /> New ticket</a>
</div>
@forelse($tickets as $t)
    <a href="{{ route('dashboard.tickets.show', $t) }}" class="card-dark p-5 mb-3 flex items-center gap-4 hover:border-[rgba(0,170,255,0.4)] transition">
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 mb-1"><span class="font-mono text-xs text-[#2a4060]">{{ $t->ticket_ref }}</span><span class="badge badge-{{ $t->status }}">{{ str_replace('_', ' ', $t->status) }}</span></div>
            <p class="text-white font-semibold truncate">{{ $t->subject }}</p>
        </div>
        <p class="text-[#2a4060] text-xs flex-shrink-0">{{ $t->updated_at->diffForHumans() }}</p>
    </a>
@empty
    <div class="card-dark p-10 text-center">
        <x-icon.life-buoy class="w-12 h-12 text-[#1e3050] mx-auto mb-4" />
        <p class="text-[#4a6a90]">No tickets yet. Need help? Open one and we will reply fast.</p>
    </div>
@endforelse
@endsection
