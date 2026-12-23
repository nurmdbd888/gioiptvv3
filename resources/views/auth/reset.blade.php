@extends('layouts.auth')
@section('title', 'Choose a new password')

@section('content')
<h1 class="text-2xl font-black text-white mb-1">Set a new password</h1>
<p class="text-[#4a6a90] text-sm mb-7">Choose a strong password for your account</p>
@include('partials.flash')
<form method="POST" action="{{ route('password.update') }}" class="space-y-5">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div><label class="label-dark">Email</label><input type="email" name="email" value="{{ old('email', $email) }}" required class="input-dark"></div>
    <div><label class="label-dark">New password</label><input type="password" name="password" required minlength="8" class="input-dark"></div>
    <div><label class="label-dark">Confirm password</label><input type="password" name="password_confirmation" required class="input-dark"></div>
    <button class="btn-primary w-full">Reset password</button>
</form>
@endsection
