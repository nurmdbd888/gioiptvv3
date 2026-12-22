@extends('emails.layout')

@section('body')
<h1 style="margin:0 0 8px;color:#ffffff;font-size:20px;">New reply on your ticket</h1>
<p style="margin:0 0 16px;color:#4a6a90;font-size:13px;">{{ $ticket->ticket_ref }} · {{ $ticket->subject }}</p>
<div style="padding:16px;background:#080c18;border:1px solid #16304f;border-radius:10px;white-space:pre-wrap;">{{ $body }}</div>
<p style="margin:24px 0 0;"><a href="{{ $ticketUrl }}" style="display:inline-block;background:#0044ff;color:#ffffff;text-decoration:none;font-weight:bold;padding:12px 22px;border-radius:10px;">View ticket</a></p>
@endsection
