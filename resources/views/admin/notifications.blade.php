@extends('layouts.admin')
@section('title', 'Notifications')

@section('content')
<div class="max-w-2xl">
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-black text-white">Notifications</h1>
    <div class="flex gap-2">
        <form method="POST" action="{{ route('admin.notifications.read') }}">@csrf<button class="btn-ghost !py-2">Mark all read</button></form>
        <form method="POST" action="{{ route('admin.notifications.destroy-read') }}" onsubmit="return confirm('Clear all read notifications?')">@csrf @method('DELETE')<button class="btn-ghost !py-2 text-red-400 hover:text-red-300">Clear read</button></form>
    </div>
</div>
@forelse($notifications as $n)
    <div class="card-dark p-5 mb-2 flex items-start gap-3 {{ $n->is_read ? '' : 'border-[rgba(0,170,255,0.3)] bg-[rgba(0,68,255,0.05)]' }}">
        <span class="w-2 h-2 rounded-full mt-1.5 flex-shrink-0 {{ $n->is_read ? 'bg-[#1e3050]' : 'bg-[#0044ff]' }}"></span>
        <a href="{{ $n->link ?: '#' }}" class="flex-1 min-w-0"><p class="text-white text-sm font-semibold">{{ $n->title }}</p><p class="text-[#4a6a90] text-xs mt-0.5">{{ $n->message }}</p></a>
        <p class="text-[#2a4060] text-xs flex-shrink-0">{{ $n->created_at->diffForHumans() }}</p>
        <form method="POST" action="{{ route('admin.notifications.destroy', $n) }}" onsubmit="return confirm('Delete this notification?')">@csrf @method('DELETE')<button class="text-[#4a6a90] hover:text-red-400" aria-label="Delete notification"><x-icon.trash-2 class="w-4 h-4" /></button></form>
    </div>
@empty
    <div class="card-dark p-16 text-center"><x-icon.bell class="w-12 h-12 text-[#1e3050] mx-auto mb-4" /><p class="text-[#4a6a90]">No notifications yet.</p></div>
@endforelse
<div class="mt-4">{{ $notifications->links() }}</div>
</div>
@endsection
