@extends('layouts.admin')
@section('title', $template->exists ? 'Edit mail template' : 'New mail template')
@section('content')
@php
    $previewSubject = old('subject', $template->subject ?: 'Your {{site_name}} credentials');
    $previewBody = old('body', $template->body ?: '<h1>Welcome, {{name}}</h1><p>Your message goes here.</p>');
@endphp
<div class="max-w-7xl" x-data="{ subject: @js($previewSubject), body: @js($previewBody), values: { name: 'Alex Customer', email: 'customer@example.com', site_name: @js(config('app.name', 'GIO IPTV')), order_ref: 'GIO-261221-MPTA', plan_name: 'Regular HD - 3 Months', expiry_date: '22 Mar 2027', credentials_url: '#', dashboard_url: '#', days: '3', ticket_ref: 'TKT-1001', ticket_subject: 'Setup help', ticket_url: '#', message: 'Thanks for contacting support.', reset_url: '#' }, render(value) { return String(value || '').replace(/\{\{\s*([a-z_]+)\s*\}\}/gi, (_, key) => this.values[key] ?? ('{' + '{' + key + '}' + '}')); }, previewSubject() { return this.render(this.subject); }, previewBody() { return this.render(this.body); } }">
<a href="{{ route('admin.mail.index') }}" class="inline-flex items-center gap-2 text-sm text-[#4a6a90] hover:text-white mb-4"><x-icon.arrow-left class="w-4 h-4" /> Mail Center</a>
<h1 class="text-2xl font-black text-white mb-6">{{ $template->exists ? 'Edit mail template' : 'New mail template' }}</h1>
<form method="POST" action="{{ $template->exists ? route('admin.mail.update', $template) : route('admin.mail.store') }}" class="grid grid-cols-1 xl:grid-cols-2 gap-6 items-start">
    @csrf @if($template->exists) @method('PUT') @endif
    <div class="card-dark p-6 space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4"><div><label class="label-dark">Template name</label><input name="name" required value="{{ old('name', $template->name) }}" class="input-dark"></div><div><label class="label-dark">Slug</label><input name="slug" required value="{{ old('slug', $template->slug) }}" class="input-dark" placeholder="welcome-email"><p class="text-xs text-[#2a4060] mt-1">Letters, numbers, dashes and underscores only.</p></div></div>
        <div><label class="label-dark">Subject</label><input name="subject" required x-model="subject" value="{{ $previewSubject }}" class="input-dark"></div>
        <div><label class="label-dark">HTML body</label><textarea name="body" required rows="18" x-model="body" class="input-dark resize-y font-mono text-sm" placeholder="&lt;h1&gt;Hello &#123;&#123;name&#125;&#125;&lt;/h1&gt;">{{ $previewBody }}</textarea><p class="text-xs text-[#4a6a90] mt-1">Available placeholders: <code>&#123;&#123;name&#125;&#125;</code>, <code>&#123;&#123;email&#125;&#125;</code>, <code>&#123;&#123;site_name&#125;&#125;</code>, <code>&#123;&#123;order_ref&#125;&#125;</code>, <code>&#123;&#123;plan_name&#125;&#125;</code>, <code>&#123;&#123;credentials_url&#125;&#125;</code> and more.</p></div>
        <label class="flex items-center gap-2 text-sm text-[#8ab4d4]"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $template->exists ? $template->is_active : true))> Active template</label>
        <div class="flex gap-3"><button class="btn-primary">Save template</button><a href="{{ route('admin.mail.index') }}" class="btn-ghost">Cancel</a></div>
    </div>
    <aside class="card-dark p-6 xl:sticky xl:top-6"><div class="flex items-center justify-between gap-3 mb-4"><div><h2 class="text-white font-bold">Live email preview</h2><p class="text-[#4a6a90] text-xs mt-1">Uses sample customer data and updates as you type.</p></div><span class="badge badge-active">Preview</span></div><div class="rounded-2xl overflow-hidden border border-white/10 bg-[#080c18] shadow-2xl"><div class="px-5 py-4 border-b border-white/10"><p class="text-[10px] uppercase tracking-widest text-[#4a6a90]">Subject</p><p class="text-white font-semibold mt-1" x-text="previewSubject()"></p></div><div class="p-5 min-h-[360px] text-[#c0d8f0] leading-relaxed" x-html="previewBody()"></div><div class="px-5 py-4 border-t border-white/10 text-[#4a6a90] text-xs">To: <span class="text-[#8ab4d4]">customer@example.com</span></div></div><p class="text-xs text-[#4a6a90] mt-3">Saving this template updates future emails that use its slug. The Credentials delivery template is used when you send credentials from an order.</p></aside>
</form>
</div>
@endsection
