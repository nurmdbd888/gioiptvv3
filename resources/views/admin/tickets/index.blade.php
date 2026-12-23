@extends('layouts.admin')
@section('title', 'Tickets')

@section('content')
<h1 class="text-2xl font-black text-white mb-6">Support tickets</h1>
<div class="flex gap-2 mb-5 overflow-x-auto pb-1">
    @foreach(['' => 'All', 'open' => 'Open', 'in_progress' => 'In progress', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $v => $l)
        <a href="{{ route('admin.tickets.index', $v ? ['status' => $v] : []) }}" class="px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap {{ request('status', '') === $v ? 'bg-[#0044ff] text-white' : 'card-dark text-[#4a6a90] hover:text-white' }}">{{ $l }}</a>
    @endforeach
</div>
@forelse($tickets as $t)
    <div class="card-dark p-5 mb-2 flex items-center gap-4 hover:border-[rgba(0,170,255,0.4)] transition">
    <a href="{{ route('admin.tickets.show', $t) }}" class="flex-1 min-w-0">
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 mb-1 flex-wrap">
                <span class="font-mono text-xs text-[#2a4060]">{{ $t->ticket_ref }}</span>
                <span class="badge badge-{{ $t->status }}">{{ str_replace('_', ' ', $t->status) }}</span>
                <span class="text-xs {{ ['low' => 'text-slate-400', 'medium' => 'text-blue-400', 'high' => 'text-amber-400', 'urgent' => 'text-red-400 font-bold'][$t->priority] ?? '' }}">{{ $t->priority }}</span>
            </div>
            <p class="text-white font-semibold text-sm truncate">{{ $t->subject }}</p>
            <p class="text-[#4a6a90] text-xs mt-0.5">{{ $t->user->name }} · {{ $t->user->email }}</p>
        </div>
    </a>
        <div class="text-right flex-shrink-0"><p class="text-[#2a4060] text-xs">{{ $t->updated_at->diffForHumans() }}</p>@if($t->latestMessage)<p class="text-[#30d0ff] text-xs mt-1">Last: {{ $t->latestMessage->sender_role }}</p>@endif</div>
        <form method="POST" action="{{ route('admin.tickets.destroy', $t) }}" onsubmit="return confirm('Delete this ticket and all replies permanently?')">@csrf @method('DELETE')<button class="text-[#4a6a90] hover:text-red-400" aria-label="Delete ticket"><x-icon.trash-2 class="w-4 h-4" /></button></form>
    </div>
@empty
    <div class="card-dark p-16 text-center"><x-icon.life-buoy class="w-12 h-12 text-[#1e3050] mx-auto mb-4" /><p class="text-[#4a6a90]">No tickets found.</p></div>
@endforelse
<div class="mt-4">{{ $tickets->links() }}</div>
@endsection
