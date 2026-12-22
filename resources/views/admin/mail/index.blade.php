@extends('layouts.admin')
@section('title', 'Mail Center')
@section('content')
<div class="flex items-center justify-between mb-6 gap-4 flex-wrap"><div><h1 class="text-2xl font-black text-white">Mail Center</h1><p class="text-[#4a6a90] text-sm mt-1">Manage reusable ZeptoMail templates and send one-off emails.</p></div><div class="flex gap-2"><a href="{{ route('admin.mail.logs') }}" class="btn-ghost !py-2"><x-icon.file-text class="w-4 h-4" /> Delivery logs</a><a href="{{ route('admin.mail.send-form') }}" class="btn-ghost !py-2"><x-icon.send class="w-4 h-4" /> Send email</a><a href="{{ route('admin.mail.create') }}" class="btn-primary !py-2"><x-icon.plus class="w-4 h-4" /> New template</a></div></div>
<div class="p-4 rounded-xl border border-amber-400/20 bg-amber-400/10 text-amber-200 text-sm mb-5">Templates support <code class="text-amber-100">&#123;&#123;name&#125;&#125;</code>, <code class="text-amber-100">&#123;&#123;email&#125;&#125;</code>, <code class="text-amber-100">&#123;&#123;site_name&#125;&#125;</code>, order and ticket placeholders. Open any template to edit it with a live preview.</div>
@forelse($templates as $template)
    <div class="card-dark p-5 mb-3 flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-[#0044ff]/15 flex items-center justify-center"><x-icon.mail class="w-5 h-5 text-[#30d0ff]" /></div>
        <div class="flex-1 min-w-0"><div class="flex items-center gap-2 flex-wrap"><p class="text-white font-semibold">{{ $template->name }}</p><span class="badge {{ $template->is_active ? 'badge-active' : 'badge-cancelled' }}">{{ $template->is_active ? 'Active' : 'Inactive' }}</span>@if($template->slug === 'credentials')<span class="badge badge-trial">Order credentials</span>@endif</div><p class="text-[#4a6a90] text-xs mt-1 truncate">{{ $template->subject }} · {{ $template->slug }}</p></div>
        <a href="{{ route('admin.mail.send-form', ['template' => $template->id]) }}" class="btn-ghost !py-1.5 !px-3 text-xs">Send</a>
        <a href="{{ route('admin.mail.edit', $template) }}" class="btn-outline !py-1.5 !px-3 text-xs">Edit template</a>
        <form method="POST" action="{{ route('admin.mail.destroy', $template) }}" onsubmit="return confirm('Delete this mail template?')">@csrf @method('DELETE')<button class="btn-ghost !py-1.5 !px-3 text-xs text-red-400" aria-label="Delete template">Delete</button></form>
    </div>
@empty
    <div class="card-dark p-12 text-center"><x-icon.mail class="w-10 h-10 text-[#1e3050] mx-auto mb-3" /><p class="text-[#4a6a90]">No mail templates yet.</p><a href="{{ route('admin.mail.create') }}" class="btn-primary mt-4">Create first template</a></div>
@endforelse
@endsection
