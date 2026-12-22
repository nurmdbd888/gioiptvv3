@extends('layouts.admin')
@section('title', 'WordPress import complete')

@section('content')
<div class="max-w-3xl">
<h1 class="text-2xl font-black text-white mb-6">WordPress import complete</h1>
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
    @foreach([['Imported', $imported, 'text-green-400'], ['Duplicates skipped', $duplicates, 'text-amber-400'], ['Other skipped', $skipped, 'text-[#8ab4d4]'], ['Failed', $failed, 'text-red-400']] as [$label, $value, $color])<div class="card-dark p-4"><p class="text-2xl font-black {{ $color }}">{{ $value }}</p><p class="text-[#4a6a90] text-xs mt-1">{{ $label }}</p></div>@endforeach
</div>
@if($importErrors)<div class="card-dark p-5 mb-6"><p class="text-red-300 font-semibold mb-2">Some posts could not be imported:</p><ul class="list-disc list-inside text-[#8ab4d4] text-sm">@foreach($importErrors as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="flex gap-3"><a href="{{ route('admin.blog.index') }}" class="btn-primary">View posts</a><a href="{{ route('admin.blog.import') }}" class="btn-ghost">Import another file</a></div>
</div>
@endsection
