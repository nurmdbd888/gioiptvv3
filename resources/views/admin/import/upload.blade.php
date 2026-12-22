@extends('layouts.admin')
@section('title', 'Import')

@section('content')
<div class="max-w-3xl">
<h1 class="text-2xl font-black text-white mb-1">Import data</h1>
<p class="text-[#4a6a90] text-sm mb-6">Bring in customers and orders from a WooCommerce / WordPress CSV export or any spreadsheet saved as CSV.</p>
<form method="POST" action="{{ route('admin.import.upload') }}" enctype="multipart/form-data" class="card-dark p-8">
    @csrf
    <label class="block border-2 border-dashed border-[rgba(0,170,255,0.25)] rounded-2xl p-14 text-center cursor-pointer hover:border-[rgba(0,170,255,0.5)] transition">
        <x-icon.upload class="w-12 h-12 text-[#1e3050] mx-auto mb-4" />
        <p class="text-white font-bold text-lg mb-1">Choose your CSV or XML file</p>
        <p class="text-[#4a6a90] text-sm mb-4" id="fname">.csv or .xml up to 100 MB</p>
        <span class="btn-primary pointer-events-none">Browse</span>
        <input type="file" name="csv" accept=".csv,.xml,text/csv,text/plain,text/xml,application/xml" required class="hidden" onchange="document.getElementById('fname').textContent = this.files[0].name">
    </label>
    <button class="btn-primary mt-5">Upload &amp; map columns →</button>
    <div class="mt-6 p-4 bg-[#080c18] rounded-xl border border-[rgba(0,170,255,0.1)] text-xs text-[#4a6a90] space-y-1">
        <p class="text-[#30d0ff] font-bold uppercase tracking-wider mb-2">Tips</p>
        <p>• WooCommerce → Orders → Export, include billing email, name, phone, country, order total and order date.</p>
        <p>• Add columns for M3U URL, EPG URL or Xtream details if you have them.</p>
        <p>• Existing customers are matched by email. New ones get a random password and can use “Forgot password”.</p>
    </div>
</form>
</div>
@endsection
