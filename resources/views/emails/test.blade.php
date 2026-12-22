@extends('emails.layout')

@section('body')
<h1 style="margin:0 0 8px;color:#ffffff;font-size:22px;">✓ ZeptoMail is working</h1>
<p style="margin:0;">This is a test message from your {{ $siteName }} admin panel. Credentials, reminders and password resets will be delivered the same way.</p>
@endsection
