@extends('layouts.app')

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org', '@type' => 'Article',
    'headline' => $post->title, 'description' => $post->excerpt,
    'image' => $post->cover_image ? (str_starts_with($post->cover_image, '/') ? url(ltrim($post->cover_image, '/')) : $post->cover_image) : null,
    'articleSection' => $post->category,
    'keywords' => $post->tags,
    'author' => ['@type' => 'Organization', 'name' => $site['site_name'] ?? 'GIO IPTV'],
    'publisher' => ['@type' => 'Organization', 'name' => $site['site_name'] ?? 'GIO IPTV'],
    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => url('/blog/' . $post->slug)],
    'datePublished' => optional($post->published_at)->toIso8601String(),
    'dateModified' => $post->updated_at->toIso8601String(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<article class="py-20 bg-black min-h-screen">
    <div class="max-w-3xl mx-auto px-6">
        <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 text-sm text-white/40 hover:text-white mb-8"><x-icon.arrow-left class="w-4 h-4" /> All posts</a>
        @if($post->category)<p class="text-[#30d0ff] text-xs font-bold uppercase tracking-wider mb-3">{{ $post->category }}</p>@endif
        <h1 class="text-4xl sm:text-5xl font-black text-white leading-tight tracking-tight mb-4">{{ $post->title }}</h1>
        <p class="text-white/30 text-sm mb-8">{{ optional($post->published_at)->format('d M Y') }} · {{ $post->readTime() }} min read</p>
        @if($post->cover_image)<img src="{{ $post->cover_image }}" alt="{{ $post->title }}" class="w-full rounded-3xl mb-10">@endif
        <div class="article">{!! $post->content !!}</div>
    </div>

    @if($related->count())
        <div class="max-w-5xl mx-auto px-6 mt-20 pt-10 border-t border-white/5">
            <h3 class="text-white font-bold text-xl mb-6">Keep reading</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($related as $r)
                    <a href="{{ route('blog.show', $r->slug) }}" class="p-5 rounded-2xl border border-white/5 bg-white/[0.02] hover:bg-white/[0.05] transition">
                        <p class="text-white font-semibold text-sm leading-snug">{{ $r->title }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</article>
@endsection
