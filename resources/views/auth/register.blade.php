@extends('layouts.auth')
@section('title', 'Create account')

@section('content')
<h1 class="text-2xl font-black text-white mb-1">Create your account</h1>
<p class="text-[#4a6a90] text-sm mb-7">Manage subscriptions, credentials and support in one place</p>
@include('partials.flash')
<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf
    <div><label class="label-dark">Full name</label><input name="name" value="{{ old('name') }}" required class="input-dark"></div>
    <div><label class="label-dark">Email</label><input type="email" name="email" value="{{ old('email') }}" required class="input-dark"></div>
    <div class="grid grid-cols-2 gap-3">
        <div><label class="label-dark">Phone</label><input name="phone" value="{{ old('phone') }}" class="input-dark" placeholder="+880…"></div>
        <div><label class="label-dark">Country</label><input name="country" value="{{ old('country') }}" class="input-dark"></div>
    </div>
    <div><label class="label-dark">Password</label><input type="password" name="password" required minlength="8" class="input-dark" placeholder="Min. 8 characters"></div>
    <div><label class="label-dark">Confirm password</label><input type="password" name="password_confirmation" required class="input-dark"></div>
    <button class="btn-primary w-full">Create account</button>
</form>
<p class="text-center text-sm text-[#4a6a90] mt-6">Already registered? <a href="{{ route('login') }}" class="text-[#30d0ff] hover:underline">Sign in</a></p>
@endsection
