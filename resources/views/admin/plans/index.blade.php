@extends('layouts.admin')
@section('title', 'Plans')

@section('content')
<script>
window.planForm = function () {
    const blank = { name: '', type: 'REGULAR', duration_months: 1, price: '', description: '', features: '', sort_order: 0, is_active: true, is_featured: false };
    return {
        open: false, action: @js(route('admin.plans.store')), method: 'POST', form: Object.assign({}, blank),
        create() { this.action = @js(route('admin.plans.store')); this.method = 'POST'; this.form = Object.assign({}, blank); this.open = true; },
        edit(plan, url) { this.action = url; this.method = 'PUT'; this.form = Object.assign({}, plan); this.open = true; },
    };
};
</script>
<div x-data="planForm()">
<div class="flex items-center justify-between mb-2">
    <h1 class="text-2xl font-black text-white">Plans</h1>
    <button type="button" x-on:click="create()" class="btn-primary !py-2"><x-icon.plus class="w-4 h-4" /> New plan</button>
</div>
<p class="text-[#4a6a90] text-sm mb-6">The pricing selector on the website is built from the active plans below. Extra-device prices are in <a href="{{ route('admin.settings') }}" class="text-[#30d0ff] hover:underline">Settings</a>.</p>

<form id="bulk-plan-form" method="POST" action="{{ route('admin.plans.bulk-status') }}" class="card-dark p-3 mb-5 flex flex-wrap items-center gap-3">
    @csrf
    <label class="flex items-center gap-2 text-[#8ab4d4] text-sm font-semibold"><input type="checkbox" onchange="document.querySelectorAll('.plan-select').forEach(c => c.checked = this.checked)"> Select all</label><span class="text-[#8ab4d4] text-sm font-semibold">Bulk plan action</span>
    <select name="is_active" class="input-dark !w-auto !py-2"><option value="">Choose action…</option><option value="1">Activate selected</option><option value="0">Deactivate selected</option></select>
    <button class="btn-outline !py-2" onclick="return confirm('Apply this status to all selected plans?')">Apply</button>
    <span class="text-[#4a6a90] text-xs">Select plans below.</span>
</form>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($plans as $p)
        <div class="card-dark p-5 {{ $p->is_active ? '' : 'opacity-50' }}">
            <div class="flex items-start justify-between mb-3">
                <div class="flex gap-1.5 flex-wrap">
                    <input type="checkbox" class="plan-select mt-1" name="plan_ids[]" value="{{ $p->id }}" form="bulk-plan-form" aria-label="Select {{ $p->name }}">
                    <span class="badge {{ $p->type === 'FOUR_K' ? 'bg-orange-500/10 text-orange-400 border-orange-500/25' : ($p->type === 'TRIAL' ? 'badge-trial' : 'badge-open') }}">{{ $p->typeLabel() }}</span>
                    @if($p->is_featured)<span class="badge bg-[#0044ff]/20 text-[#30d0ff] border-[#0044ff]/30">Featured</span>@endif
                    @unless($p->is_active)<span class="badge badge-cancelled">Inactive</span>@endunless
                </div>
                <div class="flex gap-2">
                    <button type="button" class="text-[#4a6a90] hover:text-white" x-on:click="edit(@js(['name' => $p->name, 'type' => $p->type, 'duration_months' => $p->duration_months, 'price' => $p->price, 'description' => $p->description, 'features' => $p->features, 'sort_order' => $p->sort_order, 'is_active' => $p->is_active, 'is_featured' => $p->is_featured]), @js(route('admin.plans.update', $p)))"><x-icon.pencil class="w-4 h-4" /></button>
                    <form method="POST" action="{{ route('admin.plans.destroy', $p) }}" onsubmit="return confirm('Delete this plan? (Plans with orders are only deactivated.)')">@csrf @method('DELETE')<button class="text-[#4a6a90] hover:text-red-400"><x-icon.trash-2 class="w-4 h-4" /></button></form>
                </div>
            </div>
            <h3 class="text-white font-bold text-lg">{{ $p->name }}</h3>
            <p class="text-2xl font-black text-white mb-1">${{ number_format($p->price, 2) }}<span class="text-[#4a6a90] text-sm font-normal"> / {{ $p->duration_months ? $p->duration_months . ' mo' : '24 hours' }}</span></p>
            <p class="text-[#2a4060] text-xs">{{ $p->orders_count }} order{{ $p->orders_count === 1 ? '' : 's' }}</p>
        </div>
    @endforeach
</div>

<div x-show="open" x-cloak class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4" x-on:click.self="open = false">
    <form method="POST" :action="action" class="card-dark p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto space-y-4">
        @csrf
        <input type="hidden" name="_method" :value="method">
        <h3 class="text-white font-black text-lg" x-text="method === 'POST' ? 'New plan' : 'Edit plan'"></h3>
        <div><label class="label-dark">Plan name *</label><input name="name" x-model="form.name" required class="input-dark"></div>
        <div class="grid grid-cols-3 gap-3">
            <div><label class="label-dark">Type</label><select name="type" x-model="form.type" class="input-dark"><option value="TRIAL">Trial</option><option value="REGULAR">Regular HD</option><option value="FOUR_K">4K</option></select></div>
            <div><label class="label-dark">Months (0 = 24h)</label><input type="number" min="0" name="duration_months" x-model="form.duration_months" required class="input-dark"></div>
            <div><label class="label-dark">Price ($)</label><input type="number" step="0.01" min="0" name="price" x-model="form.price" required class="input-dark"></div>
        </div>
        <div><label class="label-dark">Short description</label><input name="description" x-model="form.description" class="input-dark"></div>
        <div><label class="label-dark">Features (one per line)</label><textarea name="features" x-model="form.features" rows="4" class="input-dark resize-none"></textarea></div>
        <div class="grid grid-cols-3 gap-3 items-end">
            <div><label class="label-dark">Sort order</label><input type="number" name="sort_order" x-model="form.sort_order" class="input-dark"></div>
            <label class="flex items-center gap-2 text-sm text-[#8ab4d4] pb-3"><input type="checkbox" name="is_active" value="1" x-model="form.is_active" class="accent-[#0044ff]"> Active</label>
            <label class="flex items-center gap-2 text-sm text-[#8ab4d4] pb-3"><input type="checkbox" name="is_featured" value="1" x-model="form.is_featured" class="accent-[#0044ff]"> Featured</label>
        </div>
        <div class="flex gap-3 pt-1"><button class="btn-primary flex-1">Save plan</button><button type="button" x-on:click="open = false" class="btn-ghost">Cancel</button></div>
    </form>
</div>
</div>
@endsection
