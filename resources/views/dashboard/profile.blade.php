@extends('layouts.dashboard')
@section('title', 'Profile')

@section('content')
@php $u = auth()->user(); @endphp
<h1 class="text-2xl font-black text-white mb-6">Profile</h1>
<form method="POST" action="{{ route('dashboard.profile.update') }}" class="card-dark p-6 max-w-2xl space-y-5">
    @csrf @method('PUT')
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div><label class="label-dark">Full name</label><input name="name" value="{{ old('name', $u->name) }}" required class="input-dark"></div>
        <div><label class="label-dark">Email (cannot be changed)</label><input value="{{ $u->email }}" disabled class="input-dark opacity-50"></div>
        <div><label class="label-dark">Phone</label><input name="phone" value="{{ old('phone', $u->phone) }}" class="input-dark"></div>
        <div><label class="label-dark">Country</label><input name="country" value="{{ old('country', $u->country) }}" class="input-dark"></div>
    </div>
    <hr class="border-white/5">
    <p class="text-white text-sm font-bold">Change password <span class="text-[#4a6a90] font-normal">(optional)</span></p>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div><label class="label-dark">Current password</label><input type="password" name="current_password" class="input-dark"></div>
        <div><label class="label-dark">New password</label><input type="password" name="new_password" minlength="8" class="input-dark"></div>
        <div><label class="label-dark">Confirm new</label><input type="password" name="new_password_confirmation" class="input-dark"></div>
    </div>
    <button class="btn-primary">Save changes</button>
</form>
@endsection
