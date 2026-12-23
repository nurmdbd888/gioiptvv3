@extends('layouts.auth')
@section('title', 'Sign in')

@section('content')
<h1 class="text-2xl font-black text-white mb-1">Welcome back</h1>
<p class="text-[#4a6a90] text-sm mb-7">Sign in to manage your subscription</p>
@include('partials.flash')
<form method="POST" action="{{ route('login') }}" class="space-y-5">
    @csrf
    <div><label class="label-dark">Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus class="input-dark" placeholder="you@example.com"></div>
    <div>
        <div class="flex justify-between"><label class="label-dark">Password</label><a href="{{ route('password.request') }}" class="text-xs text-[#30d0ff] hover:underline">Forgot?</a></div>
        <input type="password" name="password" required class="input-dark" placeholder="••••••••">
    </div>
    <label class="flex items-center gap-2 text-sm text-[#4a6a90]"><input type="checkbox" name="remember" class="accent-[#0044ff]"> Remember me</label>
    <button class="btn-primary w-full">Sign in</button>
</form>
<p class="text-center text-sm text-[#4a6a90] mt-6">No account? <a href="{{ route('register') }}" class="text-[#30d0ff] hover:underline">Create one</a></p>
@endsection
