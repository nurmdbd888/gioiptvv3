@extends('emails.layout')

@section('body')
<h1 style="margin:0 0 8px;color:#ffffff;font-size:22px;">Reset your password</h1>
<p style="margin:0 0 24px;">Hi {{ explode(' ', $name)[0] }}, click the button below to choose a new password. The link is valid for 60 minutes.</p>
<a href="{{ $url }}" style="display:inline-block;background:#0044ff;color:#ffffff;text-decoration:none;font-weight:bold;padding:12px 22px;border-radius:10px;">Choose a new password</a>
<p style="margin:24px 0 0;color:#4a6a90;font-size:13px;">If you did not request this, you can ignore this email. Your password will not change.</p>
@endsection
