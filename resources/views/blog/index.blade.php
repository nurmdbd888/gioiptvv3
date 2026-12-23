@extends('layouts.app')

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'CollectionPage',
    'name' => $seo['title'] ?? 'GIO IPTV Blog',
    'url' => url('/blog'),
    'description' => $seo['description'] ?? null,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<section class="py-24 bg-black min-h-screen">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-12">
            <p class="text-[#0044ff] text-sm font-bold uppercase tracking-[4px] mb-4">Blog</p>
            <h1 class="text-4xl sm:text-5xl font-black text-white tracking-tight">Guides &amp; news</h1>
        </div>

        @if($categories->count())
            <div class="flex flex-wrap gap-2 justify-center mb-10">
                <a href="{{ route('blog') }}" class="px-4 py-2 rounded-full text-sm border {{ !$activeCategory ? 'bg-[#0044ff] border-[#0044ff] text-white' : 'border-white/10 text-white/50 hover:text-white' }}">All</a>
                @foreach($categories as $c)
                    <a href="{{ route('blog', ['category' => $c]) }}" class="px-4 py-2 rounded-full text-sm border {{ $activeCategory === $c ? 'bg-[#0044ff] border-[#0044ff] text-white' : 'border-white/10 text-white/50 hover:text-white' }}">{{ $c }}</a>
                @endforeach
            </div>
        @endif

        @if($posts->isEmpty())
            <p class="text-center text-white/40 py-20">No posts yet. Check back soon.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($posts as $p)
                    <a href="{{ route('blog.show', $p->slug) }}" class="group rounded-3xl border border-white/5 bg-white/[0.02] hover:bg-white/[0.05] hover:border-white/10 transition overflow-hidden flex flex-col">
                        @if($p->cover_image)
                            <img src="{{ $p->cover_image }}" alt="{{ $p->title }}" class="h-44 w-full object-cover" loading="lazy">
                        @else
                            <div class="h-44 bg-gradient-to-br from-[#0044ff]/30 to-[#00aaff]/10 flex items-center justify-center"><x-icon.tv class="w-10 h-10 text-white/30" /></div>
                        @endif
                        <div class="p-6 flex-1 flex flex-col">
                            @if($p->category)<span class="text-[#30d0ff] text-xs font-bold uppercase tracking-wider mb-2">{{ $p->category }}</span>@endif
                            <h2 class="text-white font-bold text-lg leading-snug mb-2 group-hover:text-[#30d0ff] transition">{{ $p->title }}</h2>
                            <p class="text-white/40 text-sm leading-relaxed line-clamp-3 flex-1">{{ $p->excerpt }}</p>
                            <p class="text-white/25 text-xs mt-4">{{ optional($p->published_at)->format('d M Y') }} · {{ $p->readTime() }} min read</p>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="mt-10">{{ $posts->links() }}</div>
        @endif
    </div>
</section>
@endsection
