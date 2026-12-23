@extends('layouts.admin')
@section('title', 'Import: map columns')

@section('content')
<div class="max-w-4xl">
<h1 class="text-2xl font-black text-white mb-1">Map columns</h1>
<p class="text-[#4a6a90] text-sm mb-6">{{ $total }} data rows found. Match your CSV columns to the fields. Rows without a valid email are skipped.</p>

<form method="POST" action="{{ route('admin.import.run') }}" class="card-dark p-6 mb-6">
    @csrf
    <input type="hidden" name="path" value="{{ $path }}">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 mb-6">
        @foreach($fields as $key => $label)
            <div class="flex items-center gap-3">
                <label class="text-xs text-[#8ab4d4] font-medium w-36 flex-shrink-0">{{ $label }}</label>
                <select name="map[{{ $key }}]" class="input-dark !py-2 !text-xs flex-1">
                    <option value="">— skip —</option>
                    @foreach($headers as $h)<option value="{{ $h }}" @selected(($auto[$key] ?? null) === $h)>{{ $h }}</option>@endforeach
                </select>
            </div>
        @endforeach
    </div>
    <div class="mb-6 max-w-sm">
        <label class="label-dark">Plan for all imported orders *</label>
        <select name="plan_id" required class="input-dark"><option value="">Select a plan…</option>@foreach($plans as $p)<option value="{{ $p->id }}">{{ $p->name }} (${{ number_format($p->price, 2) }})</option>@endforeach</select>
        <p class="text-xs text-[#2a4060] mt-1">If the CSV has no expiry date, it is calculated from the start date and this plan.</p>
    </div>
    <div class="flex gap-3"><button class="btn-primary">Import {{ $total }} rows</button><a href="{{ route('admin.import') }}" class="btn-ghost">Start over</a></div>
</form>

<div class="card-dark overflow-hidden">
    <div class="px-5 py-3 border-b border-white/5 text-white font-bold text-sm">Preview (first {{ count($preview) }} rows)</div>
    <div class="overflow-x-auto"><table class="w-full text-xs">
        <thead><tr class="border-b border-white/5">@foreach($headers as $h)<th class="th">{{ $h }}</th>@endforeach</tr></thead>
        <tbody>@foreach($preview as $row)<tr class="border-b border-white/[0.03]">@foreach($headers as $i => $h)<td class="td text-[#8ab4d4] max-w-[180px] truncate">{{ $row[$i] ?? '' }}</td>@endforeach</tr>@endforeach</tbody>
    </table></div>
</div>
</div>
@endsection
