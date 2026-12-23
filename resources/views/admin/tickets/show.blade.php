@extends('layouts.admin')
@section('title', $ticket->ticket_ref)

@section('content')
<div class="max-w-3xl">
<div class="flex items-start justify-between gap-4 mb-5 flex-wrap">
    <div class="flex items-start gap-3">
        <a href="{{ route('admin.tickets.index') }}" class="text-[#4a6a90] hover:text-white mt-1"><x-icon.arrow-left class="w-5 h-5" /></a>
        <div><h1 class="text-lg font-black text-white leading-tight">{{ $ticket->subject }}</h1><p class="text-[#4a6a90] text-xs">{{ $ticket->ticket_ref }} · priority {{ $ticket->priority }}</p></div>
    </div>
    <form method="POST" action="{{ route('admin.tickets.status', $ticket) }}" class="flex gap-2">@csrf @method('PUT')
        <select name="status" class="input-dark !w-40 !py-2" onchange="this.form.submit()">@foreach(['open','in_progress','resolved','closed'] as $s)<option value="{{ $s }}" @selected($ticket->status === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>@endforeach</select>
    </form>
</div>

<div class="flex justify-end mb-5">
    <form method="POST" action="{{ route('admin.tickets.destroy', $ticket) }}" onsubmit="return confirm('Delete this ticket and all replies permanently?')">@csrf @method('DELETE')
        <button class="btn-ghost !py-2 text-red-400 hover:text-red-300"><x-icon.trash-2 class="w-4 h-4" /> Delete ticket</button>
    </form>
</div>

<div class="card-dark p-4 mb-5 flex items-center gap-4">
    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#0044ff] to-[#00aaff] flex items-center justify-center text-white text-sm font-bold">{{ strtoupper(substr($ticket->user->name, 0, 1)) }}</div>
    <div class="flex-1 min-w-0"><p class="text-white text-sm font-semibold">{{ $ticket->user->name }}</p><p class="text-[#4a6a90] text-xs">{{ $ticket->user->email }}</p></div>
    <a href="{{ route('admin.customers.show', $ticket->user) }}" class="text-xs text-[#30d0ff] hover:underline">View customer →</a>
</div>

<div class="space-y-4 mb-5">
    @foreach($ticket->messages as $m)
        @php $admin = $m->sender_role === 'admin'; @endphp
        <div class="flex {{ $admin ? 'justify-end' : 'justify-start' }}">
            <div class="max-w-[85%] rounded-2xl px-4 py-3 text-sm {{ $admin ? 'bg-gradient-to-br from-[#0044ff] to-[#0066ff] text-white rounded-br-sm' : 'card-dark text-[#c0d8f0] rounded-bl-sm' }}">
                <p class="text-xs font-bold mb-1 {{ $admin ? 'text-blue-200' : 'text-[#30d0ff]' }}">{{ $admin ? 'Support team' : $ticket->user->name }}</p>
                <p class="leading-relaxed whitespace-pre-wrap">{{ $m->message }}</p>
                <p class="text-xs mt-1.5 {{ $admin ? 'text-blue-200' : 'text-[#2a4060]' }}">{{ $m->created_at->format('d M Y, H:i') }}</p>
            </div>
        </div>
    @endforeach
</div>

@if($ticket->status !== 'closed')
<form method="POST" action="{{ route('admin.tickets.reply', $ticket) }}" class="card-dark p-4">@csrf
    <p class="text-xs text-[#4a6a90] font-semibold mb-2">Reply as support team (the customer is also emailed)</p>
    <textarea name="message" rows="4" required class="input-dark resize-none mb-3" placeholder="Type your reply…"></textarea>
    <button class="btn-primary !py-2"><x-icon.send class="w-4 h-4" /> Send reply</button>
</form>
@endif
</div>
@endsection
