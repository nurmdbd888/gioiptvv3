@extends('layouts.admin')
@section('title', 'Mail delivery logs')

@section('content')
<div class="flex items-center justify-between mb-6 gap-4">
    <div><a href="{{ route('admin.mail.index') }}" class="text-sm text-[#4a6a90] hover:text-white">← Mail Center</a><h1 class="text-2xl font-black text-white mt-2">Delivery logs</h1></div>
    <a href="{{ route('admin.mail.send-form') }}" class="btn-primary !py-2"><x-icon.send class="w-4 h-4" /> Send email</a>
</div>
<div class="grid grid-cols-3 gap-3 mb-5">
    <div class="card-dark p-4"><p class="text-2xl font-black text-green-400">{{ $stats['sent'] }}</p><p class="text-[#4a6a90] text-xs mt-1">Sent</p></div>
    <div class="card-dark p-4"><p class="text-2xl font-black text-red-400">{{ $stats['failed'] }}</p><p class="text-[#4a6a90] text-xs mt-1">Failed</p></div>
    <div class="card-dark p-4"><p class="text-2xl font-black text-amber-400">{{ $stats['sending'] }}</p><p class="text-[#4a6a90] text-xs mt-1">In progress</p></div>
</div>
<form method="GET" class="flex flex-wrap gap-3 mb-5">
    <input name="search" value="{{ request('search') }}" class="input-dark !w-64 !py-2" placeholder="Search recipient or subject">
    <select name="status" class="input-dark !w-auto !py-2"><option value="">All statuses</option>@foreach(['sent','failed','sending'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>@endforeach</select>
    <input name="event" value="{{ request('event') }}" class="input-dark !w-48 !py-2" placeholder="Event e.g. credentials">
    <button class="btn-ghost !py-2">Filter</button>
</form>
<div class="card-dark overflow-hidden"><div class="overflow-x-auto"><table class="w-full text-sm"><thead><tr class="border-b border-white/5"><th class="th">Recipient</th><th class="th">Subject</th><th class="th">Event</th><th class="th">Status</th><th class="th">Date</th><th class="th"></th></tr></thead><tbody>
@forelse($logs as $log)
<tr class="border-b border-white/[0.03]"><td class="td"><p class="text-white text-xs font-medium">{{ $log->recipient_name ?: '—' }}</p><p class="text-[#4a6a90] text-xs">{{ $log->recipient_email }}</p></td><td class="td text-[#8ab4d4] text-xs max-w-sm truncate">{{ $log->subject }}@if($log->error_message)<span class="block text-red-300/70 truncate" title="{{ $log->error_message }}">{{ $log->error_message }}</span>@endif</td><td class="td text-[#4a6a90] text-xs">{{ $log->event ?: '—' }}</td><td class="td"><span class="badge {{ $log->status === 'sent' ? 'badge-active' : ($log->status === 'failed' ? 'badge-expired' : 'badge-trial') }}">{{ $log->status }}</span></td><td class="td text-[#4a6a90] text-xs">{{ $log->created_at->format('d M Y, H:i') }}</td><td class="td">@if($log->status === 'failed' && $log->encrypted_payload)<form method="POST" action="{{ route('admin.mail.logs.retry', $log) }}" onsubmit="return confirm('Retry this email?')">@csrf<button class="text-xs text-[#30d0ff] hover:underline">Retry</button></form>@endif</td></tr>
@empty
<tr><td colspan="6" class="td text-center py-10 text-[#4a6a90]">No emails match these filters.</td></tr>
@endforelse
</tbody></table></div></div><div class="mt-4">{{ $logs->links() }}</div>
@endsection
