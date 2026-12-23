@extends('layouts.admin')
@section('title', 'Send email')

@section('content')
<div class="max-w-4xl">
<a href="{{ route('admin.mail.index') }}" class="inline-flex items-center gap-2 text-sm text-[#4a6a90] hover:text-white mb-4"><x-icon.arrow-left class="w-4 h-4" /> Mail Center</a>
<h1 class="text-2xl font-black text-white mb-2">Send email</h1>
<p class="text-[#4a6a90] text-sm mb-6">This sends immediately through the configured ZeptoMail account.</p>
<form method="POST" action="{{ route('admin.mail.send') }}" class="card-dark p-6 space-y-5" x-data="{ to: @js(old('to')), name: @js(old('name')) }">
    @csrf
    @if($template)<input type="hidden" name="template_id" value="{{ $template->id }}">@endif
    <div><label class="label-dark">Choose existing customer (optional)</label><select name="customer_id" class="input-dark" x-on:change="const option = $event.target.selectedOptions[0]; if (option.value) { to = option.dataset.email; name = option.dataset.name; }"><option value="">Enter an external recipient manually</option>@foreach($customers as $customer)<option value="{{ $customer->id }}" data-email="{{ $customer->email }}" data-name="{{ $customer->name }}">{{ $customer->name }} — {{ $customer->email }}</option>@endforeach</select></div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4"><div><label class="label-dark">Recipient email</label><input type="email" name="to" required x-model="to" class="input-dark" placeholder="customer@example.com"></div><div><label class="label-dark">Recipient name</label><input name="name" x-model="name" class="input-dark" placeholder="Customer name"></div></div>
    <div><label class="label-dark">Subject</label><input name="subject" required value="{{ old('subject', $template?->subject) }}" class="input-dark"></div>
    <div><label class="label-dark">HTML body</label><textarea name="body" required rows="16" class="input-dark resize-y font-mono text-sm">{{ old('body', $template?->body) }}</textarea><p class="text-xs text-[#4a6a90] mt-1">Placeholders are replaced for the recipient: <code>&#123;&#123;name&#125;&#125;</code>, <code>&#123;&#123;email&#125;&#125;</code>, <code>&#123;&#123;site_name&#125;&#125;</code>.</p></div>
    <button class="btn-primary"><x-icon.send class="w-4 h-4" /> Send through ZeptoMail</button>
</form>
</div>
@endsection
