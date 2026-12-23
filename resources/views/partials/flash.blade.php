@if(session('status'))
    <div class="mb-5 rounded-xl border border-green-500/25 bg-green-500/10 px-4 py-3 text-sm text-green-300">{{ session('status') }}</div>
@endif
@if(session('error'))
    <div class="mb-5 rounded-xl border border-red-500/25 bg-red-500/10 px-4 py-3 text-sm text-red-300">{{ session('error') }}</div>
@endif
@if(is_object($errors) && method_exists($errors, 'any') && $errors->any())
    <div class="mb-5 rounded-xl border border-red-500/25 bg-red-500/10 px-4 py-3 text-sm text-red-300">
        <ul class="list-disc pl-5 space-y-0.5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif
