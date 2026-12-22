@extends('layouts.admin')
@section('title', 'SEO manager')

@section('content')
<div class="max-w-3xl">
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-black text-white">SEO manager</h1>
    <a href="{{ url('/sitemap.xml') }}" target="_blank" class="btn-ghost !py-2"><x-icon.external-link class="w-4 h-4" /> Sitemap</a>
</div>
<div class="flex gap-1 mb-6 bg-[#0d1624] p-1 rounded-xl border border-[rgba(0,170,255,0.1)] w-fit">
    @foreach($pages as $key => $label)
        <a href="{{ route('admin.seo', ['page' => $key]) }}" class="px-5 py-2 rounded-lg text-sm font-medium {{ $page === $key ? 'bg-[#0044ff] text-white' : 'text-[#4a6a90] hover:text-white' }}">{{ $label }}</a>
    @endforeach
</div>
<form method="POST" action="{{ route('admin.seo.update', $page) }}" class="card-dark p-6 space-y-5" x-data="{ t: @js(old('meta_title', $seo->meta_title ?? '')), d: @js(old('meta_description', $seo->meta_description ?? '')) }">
    @csrf @method('PUT')
    <div><div class="flex justify-between"><label class="label-dark">Meta title</label><span class="text-xs" :class="t.length > 60 ? 'text-red-400' : 'text-[#2a4060]'" x-text="t.length + '/60'"></span></div><input name="meta_title" x-model="t" class="input-dark"></div>
    <div><div class="flex justify-between"><label class="label-dark">Meta description</label><span class="text-xs" :class="d.length > 160 ? 'text-red-400' : 'text-[#2a4060]'" x-text="d.length + '/160'"></span></div><textarea name="meta_description" x-model="d" rows="3" class="input-dark resize-none"></textarea></div>
    <div><label class="label-dark">Keywords</label><input name="meta_keywords" value="{{ old('meta_keywords', $seo->meta_keywords) }}" class="input-dark"></div>
    <div><label class="label-dark">OG image URL</label><input name="og_image" value="{{ old('og_image', $seo->og_image) }}" class="input-dark" placeholder="https://…"></div>
    <div class="bg-white rounded-xl p-4">
        <p class="text-blue-700 text-base font-medium truncate" x-text="t || 'Page title'"></p>
        <p class="text-green-700 text-xs">{{ url($page === 'home' ? '/' : '/' . $page) }}</p>
        <p class="text-gray-600 text-sm mt-1" x-text="d || 'Your description appears here in Google results.'"></p>
    </div>
    <div class="flex flex-wrap gap-3">
        <button class="btn-primary">Save SEO settings</button>
        <form method="POST" action="{{ route('admin.seo.destroy', $page) }}" onsubmit="return confirm('Reset this page SEO to site defaults?')">@csrf @method('DELETE')<button class="btn-ghost text-red-400 hover:text-red-300">Reset page SEO</button></form>
    </div>
</form>
</div>
@endsection
