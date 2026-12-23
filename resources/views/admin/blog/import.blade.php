@extends('layouts.admin')
@section('title', 'Import WordPress blog')

@section('content')
<div class="max-w-3xl">
<a href="{{ route('admin.blog.index') }}" class="inline-flex items-center gap-2 text-sm text-[#4a6a90] hover:text-white mb-4"><x-icon.arrow-left class="w-4 h-4" /> Posts</a>
<h1 class="text-2xl font-black text-white mb-2">Import WordPress blog</h1>
<p class="text-[#4a6a90] text-sm mb-6">Upload a WordPress Tools → Export → All content XML file. Existing posts with the same slug are skipped automatically.</p>
<div class="card-dark p-5 mb-5 text-sm text-[#8ab4d4] space-y-2"><p class="text-white font-semibold">Imported fields</p><p>Title, content, excerpt, slug, publish status/date, categories, tags, description, and featured-image source URL.</p><p class="text-[#4a6a90]">The importer does not download third-party images automatically. Review image rights and replace or upload local images from the post editor when needed.</p></div>
<form method="POST" action="{{ route('admin.blog.import.run') }}" enctype="multipart/form-data" class="card-dark p-6 space-y-5">@csrf
    <div><label class="label-dark">WordPress XML export</label><input type="file" name="wordpress_xml" required accept=".xml,text/xml,application/xml" class="input-dark file:mr-3 file:rounded-lg file:border-0 file:bg-[#0044ff] file:px-3 file:py-2 file:text-white"><p class="text-xs text-[#2a4060] mt-1">Maximum 20 MB. WordPress WXR XML only.</p></div>
    <button class="btn-primary"><x-icon.upload class="w-4 h-4" /> Import posts</button>
</form>
</div>
@endsection
