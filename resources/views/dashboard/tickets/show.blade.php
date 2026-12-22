@extends('layouts.dashboard')
@section('title', $ticket->ticket_ref)

@section('content')
<a href="{{ route('dashboard.tickets') }}" class="inline-flex items-center gap-2 text-sm text-[#4a6a90] hover:text-white mb-5"><x-icon.arrow-left class="w-4 h-4" /> Tickets</a>
<div class="flex items-center gap-3 mb-6 flex-wrap">
    <h1 class="text-xl font-black text-white">{{ $ticket->subject }}</h1>
    <span class="badge badge-{{ $ticket->status }}">{{ str_replace('_', ' ', $ticket->status) }}</span>
</div>
<div class="space-y-4 mb-6 max-w-2xl">
    @foreach($ticket->messages as $m)
        @php $mine = $m->sender_role === 'customer'; @endphp
        <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
            <div class="max-w-[85%] rounded-2xl px-4 py-3 text-sm {{ $mine ? 'bg-gradient-to-br from-[#0044ff] to-[#0066ff] text-white rounded-br-sm' : 'card-dark text-[#c0d8f0] rounded-bl-sm' }}">
                <p class="text-xs font-bold mb-1 {{ $mine ? 'text-blue-200' : 'text-[#30d0ff]' }}">{{ $mine ? 'You' : 'Support team' }}</p>
                <p class="leading-relaxed whitespace-pre-wrap">{{ $m->message }}</p>
                <p class="text-xs mt-1.5 {{ $mine ? 'text-blue-200' : 'text-[#2a4060]' }}">{{ $m->created_at->format('d M Y, H:i') }}</p>
            </div>
        </div>
    @endforeach
</div>
@if($ticket->status !== 'closed')
    <form method="POST" action="{{ route('dashboard.tickets.reply', $ticket) }}" class="card-dark p-4 max-w-2xl">
        @csrf
        <textarea name="message" rows="3" required class="input-dark resize-none mb-3" placeholder="Write a reply…"></textarea>
        <button class="btn-primary !py-2"><x-icon.send class="w-4 h-4" /> Send reply</button>
    </form>
@else
    <p class="text-[#4a6a90] text-sm">This ticket is closed. Open a new one if you still need help.</p>
@endif
@endsection
