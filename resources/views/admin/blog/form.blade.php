@extends('layouts.admin')
@section('title', $post->exists ? 'Edit post' : 'New post')

@section('content')
@php $f = fn ($k) => old($k, $post->{$k}); @endphp
<script>
window.blogEditor = function (startSlug) {
    return {
        tab: 'write', html: '', slugTouched: startSlug !== '',
        wrap(open, close) {
            const t = this.$refs.body, s = t.selectionStart, e = t.selectionEnd;
            t.setRangeText(open + t.value.substring(s, e) + close, s, e, 'end'); t.focus();
        },
        link() { const u = prompt('Link URL:'); if (u) { this.wrap('<a href="' + u + '">', '</a>'); } },
        image() { const u = prompt('Image URL:'); if (u) { this.wrap('<img src="' + u + '" alt="">', ''); } },
        slugify(v) { return v.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, ''); },
    };
};
</script>
<a href="{{ route('admin.blog.index') }}" class="inline-flex items-center gap-2 text-sm text-[#4a6a90] hover:text-white mb-4"><x-icon.arrow-left class="w-4 h-4" /> Posts</a>

<form method="POST" action="{{ $post->exists ? route('admin.blog.update', $post) : route('admin.blog.store') }}" enctype="multipart/form-data" class="max-w-4xl"
      x-data="blogEditor(@js($post->slug ?? ''))" x-ref="form">
    @csrf
    @if($post->exists) @method('PUT') @endif

    <input name="title" value="{{ $f('title') }}" required placeholder="Post title…"
        x-on:input="if (!slugTouched) { $refs.slug.value = slugify($event.target.value) }"
        class="w-full bg-transparent text-3xl font-black text-white placeholder:text-[#1e3050] focus:outline-none mb-2 py-2">
    <div class="flex items-center gap-2 mb-6"><span class="text-[#2a4060] text-xs">Slug:</span>
        <input name="slug" x-ref="slug" value="{{ $f('slug') }}" x-on:input="slugTouched = true" class="text-xs font-mono text-[#30d0ff] bg-transparent border-b border-[rgba(0,170,255,0.2)] focus:outline-none focus:border-[#0044ff] py-0.5 flex-1"></div>

    <div class="flex gap-1 mb-5 bg-[#0d1624] p-1 rounded-xl border border-[rgba(0,170,255,0.1)] w-fit">
        <button type="button" x-on:click="tab = 'write'" class="px-5 py-2 rounded-lg text-sm font-medium" :class="tab === 'write' ? 'bg-[#0044ff] text-white' : 'text-[#4a6a90]'">Write</button>
        <button type="button" x-on:click="html = $refs.body.value; tab = 'preview'" class="px-5 py-2 rounded-lg text-sm font-medium" :class="tab === 'preview' ? 'bg-[#0044ff] text-white' : 'text-[#4a6a90]'">Preview</button>
        <button type="button" x-on:click="tab = 'seo'" class="px-5 py-2 rounded-lg text-sm font-medium" :class="tab === 'seo' ? 'bg-[#0044ff] text-white' : 'text-[#4a6a90]'">SEO &amp; details</button>
    </div>

    <div x-show="tab !== 'seo'" class="card-dark overflow-hidden mb-5">
        <div x-show="tab === 'write'" class="flex flex-wrap gap-1 px-3 py-2 border-b border-white/5 text-xs font-bold text-[#8ab4d4]">
            <button type="button" class="px-3 py-1.5 rounded hover:bg-white/5" x-on:click="wrap('<strong>', '</strong>')">B</button>
            <button type="button" class="px-3 py-1.5 rounded hover:bg-white/5 italic" x-on:click="wrap('<em>', '</em>')">I</button>
            <button type="button" class="px-3 py-1.5 rounded hover:bg-white/5" x-on:click="wrap('<h2>', '</h2>')">H2</button>
            <button type="button" class="px-3 py-1.5 rounded hover:bg-white/5" x-on:click="wrap('<h3>', '</h3>')">H3</button>
            <button type="button" class="px-3 py-1.5 rounded hover:bg-white/5" x-on:click="wrap('<p>', '</p>')">¶</button>
            <button type="button" class="px-3 py-1.5 rounded hover:bg-white/5" x-on:click="wrap('<ul>\n  <li>', '</li>\n</ul>')">List</button>
            <button type="button" class="px-3 py-1.5 rounded hover:bg-white/5" x-on:click="link()">Link</button>
            <button type="button" class="px-3 py-1.5 rounded hover:bg-white/5" x-on:click="image()">Image</button>
        </div>
        <textarea x-ref="body" name="content" x-show="tab === 'write'" rows="22" class="w-full bg-transparent px-4 py-4 font-mono text-sm text-[#c0d8f0] focus:outline-none resize-y" placeholder="Write HTML here. Use the toolbar for headings, bold, lists, links and images.">{{ $f('content') }}</textarea>
        <div x-show="tab === 'preview'" x-cloak class="article px-6 py-6 min-h-[300px]" x-html="html"></div>
    </div>

    <div x-show="tab === 'seo'" x-cloak class="card-dark p-6 space-y-5 mb-5" x-data="{ mt: @js($f('meta_title') ?? ''), md: @js($f('meta_desc') ?? '') }">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><label class="label-dark">Category</label><input name="category" value="{{ $f('category') }}" class="input-dark" placeholder="Setup guide"></div>
            <div><label class="label-dark">Tags (comma separated)</label><input name="tags" value="{{ $f('tags') }}" class="input-dark"></div>
            <div class="sm:col-span-2"><label class="label-dark">Excerpt</label><textarea name="excerpt" rows="2" class="input-dark resize-none">{{ $f('excerpt') }}</textarea></div>
            <div class="sm:col-span-2"><label class="label-dark">Cover image URL</label><input name="cover_image" value="{{ $f('cover_image') }}" class="input-dark" placeholder="https://…"><p class="text-xs text-[#2a4060] mt-1">Use an external licensed image URL, or upload a local image below.</p></div>
            <div><label class="label-dark">Upload cover image</label><input type="file" name="cover_image_file" accept="image/jpeg,image/png,image/webp,image/avif" class="input-dark file:mr-3 file:rounded-lg file:border-0 file:bg-[#0044ff] file:px-3 file:py-2 file:text-white"><p class="text-xs text-[#2a4060] mt-1">Maximum 5 MB.</p></div>
            @if($post->cover_image && str_starts_with($post->cover_image, '/uploads/blog/'))<div class="flex items-end"><label class="text-xs text-red-300 flex items-center gap-2 mb-2"><input type="checkbox" name="cover_image_remove" value="1"> Remove current uploaded image</label></div>@endif
        </div>
        <hr class="border-white/5">
        <div><div class="flex justify-between"><label class="label-dark">Meta title</label><span class="text-xs" :class="mt.length > 60 ? 'text-red-400' : 'text-[#2a4060]'" x-text="mt.length + '/60'"></span></div>
            <input name="meta_title" x-model="mt" class="input-dark" placeholder="Leave empty to use the post title"></div>
        <div><div class="flex justify-between"><label class="label-dark">Meta description</label><span class="text-xs" :class="md.length > 160 ? 'text-red-400' : 'text-[#2a4060]'" x-text="md.length + '/160'"></span></div>
            <textarea name="meta_desc" x-model="md" rows="3" class="input-dark resize-none"></textarea></div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><label class="label-dark">Keywords</label><input name="meta_keywords" value="{{ $f('meta_keywords') }}" class="input-dark"></div>
            <div><label class="label-dark">OG image URL</label><input name="og_image" value="{{ $f('og_image') }}" class="input-dark"></div>
        </div>
        <div><label class="label-dark">Publish date and time</label><input type="datetime-local" name="publish_at" value="{{ old('publish_at', $post->published_at?->format('Y-m-d\\TH:i')) }}" class="input-dark"><p class="text-xs text-[#2a4060] mt-1">A future date keeps the post hidden until that time.</p></div>
        <div class="bg-white rounded-xl p-4">
            <p class="text-blue-700 text-base font-medium truncate" x-text="mt || @js($post->title ?: 'Post title')"></p>
            <p class="text-green-700 text-xs">{{ url('/blog') }}/<span>{{ $post->slug ?: 'post-slug' }}</span></p>
            <p class="text-gray-600 text-sm mt-1" x-text="md || 'The description shown in search results.'"></p>
        </div>
    </div>

    <div class="flex items-center gap-3 pt-4 border-t border-white/5">
        <button name="status" value="draft" class="btn-outline">Save as draft</button>
        <button name="status" value="published" class="btn-primary">{{ $post->status === 'published' ? 'Update post' : 'Publish' }}</button>
        @if($post->exists && $post->status === 'published')<a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="btn-ghost">View live →</a>@endif
    </div>
</form>
@endsection
