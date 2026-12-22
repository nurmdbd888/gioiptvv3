@extends('layouts.auth')
@section('title', 'Reset password')

@section('content')
<h1 class="text-2xl font-black text-white mb-1">Forgot your password?</h1>
<p class="text-[#4a6a90] text-sm mb-7">Enter your email and we will send a reset link</p>
@include('partials.flash')
<form method="POST" action="{{ route('password.email') }}" class="space-y-5">
    @csrf
    <div><label class="label-dark">Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus class="input-dark"></div>
    <button class="btn-primary w-full">Send reset link</button>
</form>
<p class="text-center text-sm text-[#4a6a90] mt-6"><a href="{{ route('login') }}" class="text-[#30d0ff] hover:underline">Back to sign in</a></p>
@endsection
