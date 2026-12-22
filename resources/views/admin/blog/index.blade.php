@extends('layouts.admin')
@section('title', 'Blog')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-black text-white">Blog posts</h1>
    <div class="flex gap-2"><a href="{{ route('admin.blog.import') }}" class="btn-ghost !py-2"><x-icon.upload class="w-4 h-4" /> Import WordPress</a><a href="{{ route('admin.blog.create') }}" class="btn-primary !py-2"><x-icon.plus class="w-4 h-4" /> New post</a></div>
</div>
@if($posts->isEmpty())
    <div class="card-dark p-16 text-center"><x-icon.file-text class="w-12 h-12 text-[#1e3050] mx-auto mb-4" /><p class="text-[#4a6a90] mb-4">No blog posts yet.</p><a href="{{ route('admin.blog.create') }}" class="btn-primary">Write the first post</a></div>
@else
    <form id="bulk-blog-form" method="POST" action="{{ route('admin.blog.bulk-status') }}" class="card-dark p-3 mb-5 flex flex-wrap items-center gap-3">
        @csrf
        <span class="text-[#8ab4d4] text-sm font-semibold">Bulk content action</span>
        <select name="status" class="input-dark !w-auto !py-2"><option value="">Choose action…</option><option value="published">Publish selected now</option><option value="draft">Move selected to draft</option></select>
        <button class="btn-outline !py-2" onclick="return confirm('Apply this content status to all selected posts?')">Apply</button>
        <span class="text-[#4a6a90] text-xs">Select posts using the checkboxes below.</span>
    </form>
    <div class="card-dark overflow-hidden"><div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="border-b border-white/5"><th class="th"><input type="checkbox" onchange="document.querySelectorAll('.blog-select').forEach(c => c.checked = this.checked)"></th><th class="th">Title</th><th class="th">Category</th><th class="th">Status</th><th class="th">Views</th><th class="th">Created</th><th class="th"></th></tr></thead>
            <tbody>
            @foreach($posts as $p)
                <tr class="border-b border-white/[0.03] hover:bg-white/[0.02]">
                    <td class="td"><input type="checkbox" class="blog-select" name="post_ids[]" value="{{ $p->id }}" form="bulk-blog-form"></td>
                    <td class="td max-w-xs"><p class="text-white font-medium truncate">{{ $p->title }}</p><p class="text-[#2a4060] text-xs font-mono truncate">/blog/{{ $p->slug }}</p></td>
                    <td class="td text-xs text-[#8ab4d4]">{{ $p->category ?: '—' }}</td>
                    <td class="td">
                        <form method="POST" action="{{ route('admin.blog.toggle', $p) }}">@csrf
                            <button class="badge {{ $p->status === 'published' ? ($p->published_at?->isFuture() ? 'badge-trial' : 'badge-active') : 'badge-cancelled' }}" title="Click to toggle">{{ $p->status === 'published' && $p->published_at?->isFuture() ? 'Scheduled' : ucfirst($p->status) }}</button>
                        </form>
                    </td>
                    <td class="td text-[#4a6a90]">{{ number_format($p->views) }}</td>
                    <td class="td text-xs text-[#4a6a90]">{{ $p->created_at->format('d M Y') }}</td>
                    <td class="td">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.blog.edit', $p) }}" class="text-[#30d0ff]"><x-icon.pencil class="w-4 h-4" /></a>
                            @if($p->status === 'published')<a href="{{ route('blog.show', $p->slug) }}" target="_blank" class="text-[#4a6a90] hover:text-white"><x-icon.eye class="w-4 h-4" /></a>@endif
                            <form method="POST" action="{{ route('admin.blog.destroy', $p) }}" onsubmit="return confirm('Delete this post?')">@csrf @method('DELETE')<button class="text-[#4a6a90] hover:text-red-400"><x-icon.trash-2 class="w-4 h-4" /></button></form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div></div>
@endif
@endsection
