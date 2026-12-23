@extends('layouts.admin')
@section('title', 'Import complete')

@section('content')
<div class="max-w-xl mx-auto card-dark p-10 text-center">
    <x-icon.check class="w-16 h-16 text-green-400 mx-auto mb-4" />
    <h1 class="text-2xl font-black text-white mb-6">Import complete</h1>
    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="bg-green-500/10 border border-green-500/25 rounded-xl p-4"><p class="text-2xl font-black text-green-400">{{ $imported }}</p><p class="text-xs text-[#4a6a90] mt-1">Imported</p></div>
        <div class="bg-amber-500/10 border border-amber-500/25 rounded-xl p-4"><p class="text-2xl font-black text-amber-400">{{ $skipped }}</p><p class="text-xs text-[#4a6a90] mt-1">Skipped</p></div>
        <div class="bg-red-500/10 border border-red-500/25 rounded-xl p-4"><p class="text-2xl font-black text-red-400">{{ $failed }}</p><p class="text-xs text-[#4a6a90] mt-1">Failed</p></div>
    </div>
    <div class="flex gap-3 justify-center"><a href="{{ route('admin.import') }}" class="btn-outline">Import more</a><a href="{{ route('admin.orders.index') }}" class="btn-primary">View orders →</a></div>
</div>
@endsection
