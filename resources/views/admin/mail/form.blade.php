@extends('layouts.admin')
@section('title', $template->exists ? 'Edit mail template' : 'New mail template')

@section('content')
<div class="max-w-4xl">
<a href="{{ route('admin.mail.index') }}" class="inline-flex items-center gap-2 text-sm text-[#4a6a90] hover:text-white mb-4"><x-icon.arrow-left class="w-4 h-4" /> Mail Center</a>
<h1 class="text-2xl font-black text-white mb-6">{{ $template->exists ? 'Edit mail template' : 'New mail template' }}</h1>
<form method="POST" action="{{ $template->exists ? route('admin.mail.update', $template) : route('admin.mail.store') }}" class="card-dark p-6 space-y-5">
    @csrf @if($template->exists) @method('PUT') @endif
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4"><div><label class="label-dark">Template name</label><input name="name" required value="{{ old('name', $template->name) }}" class="input-dark"></div><div><label class="label-dark">Slug</label><input name="slug" required value="{{ old('slug', $template->slug) }}" class="input-dark" placeholder="welcome-email"><p class="text-xs text-[#2a4060] mt-1">Letters, numbers, dashes and underscores only.</p></div></div>
    <div><label class="label-dark">Subject</label><input name="subject" required value="{{ old('subject', $template->subject) }}" class="input-dark"></div>
    <div><label class="label-dark">HTML body</label><textarea name="body" required rows="16" class="input-dark resize-y font-mono text-sm" placeholder="&lt;h1&gt;Hello &#123;&#123;name&#125;&#125;&lt;/h1&gt;">{{ old('body', $template->body) }}</textarea><p class="text-xs text-[#4a6a90] mt-1">Available placeholders: <code>&#123;&#123;name&#125;&#125;</code>, <code>&#123;&#123;email&#125;&#125;</code>, <code>&#123;&#123;site_name&#125;&#125;</code>.</p></div>
    <label class="flex items-center gap-2 text-sm text-[#8ab4d4]"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $template->exists ? $template->is_active : true))> Active template</label>
    <div class="flex gap-3"><button class="btn-primary">Save template</button><a href="{{ route('admin.mail.index') }}" class="btn-ghost">Cancel</a></div>
</form>
</div>
@endsection
