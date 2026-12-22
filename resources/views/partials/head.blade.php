@php
    $siteName = $site['site_name'] ?? 'GIO IPTV';
    $pageTitle = $seo['title'] ?? (trim($__env->yieldContent('title')) ?: $siteName);
    $desc = $seo['description'] ?? ($site['default_meta_description'] ?? null);
    $ogImage = $seo['og_image'] ?? ($site['default_og_image'] ?? null);
    $ogImage = $ogImage && str_starts_with($ogImage, '/') ? url(ltrim($ogImage, '/')) : $ogImage;
@endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $pageTitle }}</title>
@if($desc)<meta name="description" content="{{ $desc }}">@endif
@if(!empty($seo['keywords']))<meta name="keywords" content="{{ $seo['keywords'] }}">@endif
<meta name="robots" content="{{ !empty($seo['noindex']) || !empty($noindex) ? 'noindex,nofollow' : 'index,follow' }}">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $pageTitle }}">
@if($desc)<meta property="og:description" content="{{ $desc }}">@endif
<meta property="og:type" content="{{ $seo['type'] ?? 'website' }}">
<meta property="og:url" content="{{ url()->current() }}">
@if($ogImage)<meta property="og:image" content="{{ $ogImage }}">@endif
<meta name="twitter:card" content="summary_large_image">
<meta property="og:locale" content="en_US">
<meta name="theme-color" content="#080c18">
<script>
    (() => {
        const saved = localStorage.getItem('gio-theme');
        document.documentElement.dataset.theme = saved === 'light' ? 'light' : 'dark';
    })();
</script>
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ file_exists(public_path('css/app.css')) ? filemtime(public_path('css/app.css')) : 1 }}">
<link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ file_exists(public_path('css/theme.css')) ? filemtime(public_path('css/theme.css')) : 1 }}">
<script defer src="{{ asset('js/alpine.min.js') }}"></script>
