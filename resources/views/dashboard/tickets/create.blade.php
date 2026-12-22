@extends('layouts.dashboard')
@section('title', 'New ticket')

@section('content')
<a href="{{ route('dashboard.tickets') }}" class="inline-flex items-center gap-2 text-sm text-[#4a6a90] hover:text-white mb-5"><x-icon.arrow-left class="w-4 h-4" /> Tickets</a>
<h1 class="text-2xl font-black text-white mb-6">Open a ticket</h1>
<form method="POST" action="{{ route('dashboard.tickets.store') }}" class="card-dark p-6 max-w-2xl space-y-5">
    @csrf
    <div><label class="label-dark">Subject</label><input name="subject" value="{{ old('subject') }}" required class="input-dark" placeholder="e.g. Channels are buffering"></div>
    <div><label class="label-dark">Priority</label>
        <select name="priority" class="input-dark">@foreach(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent'] as $v => $l)<option value="{{ $v }}" @selected(old('priority', 'medium') === $v)>{{ $l }}</option>@endforeach</select>
    </div>
    <div><label class="label-dark">Message</label><textarea name="message" rows="6" required class="input-dark resize-none" placeholder="Describe the problem. Include your device and app if relevant.">{{ old('message') }}</textarea></div>
    <button class="btn-primary">Submit ticket</button>
</form>
@endsection
