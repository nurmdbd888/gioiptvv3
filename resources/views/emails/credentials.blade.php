@extends('emails.layout')

@section('body')
<h1 style="margin:0 0 8px;color:#ffffff;font-size:22px;">Your stream credentials</h1>
<p style="margin:0 0 20px;">Hi {{ explode(' ', $order->user->name)[0] }}, here are the details for order <strong style="color:#30d0ff;">{{ $order->order_ref }}</strong> ({{ $order->plan->name }}, {{ $order->devices }} device{{ $order->devices > 1 ? 's' : '' }}). Your subscription runs until <strong style="color:#ffffff;">{{ $order->expiry_date->format('d M Y') }}</strong>.</p>

@php
    $rows = [];
    if ($order->portal_url) $rows[] = ['MAG Portal URL', $order->portal_url];
    if ($order->m3u_url) $rows[] = ['M3U Playlist', $order->m3u_url];
    if ($order->epg_url) $rows[] = ['EPG Guide', $order->epg_url];
    if ($order->xtream_username) {
        $rows[] = ['Xtream - Any name', $order->xtream_name ?: $siteName];
        if ($order->xtream_host) $rows[] = ['Xtream - Host', $order->xtream_host];
        $rows[] = ['Xtream - Username', $order->xtream_username];
        if ($order->xtream_password) $rows[] = ['Xtream - Password', $order->xtream_password];
    }
@endphp

@foreach($rows as [$label, $value])
    <div style="margin:0 0 10px;padding:12px 14px;background:#080c18;border:1px solid #16304f;border-radius:10px;">
        <div style="color:#4a6a90;font-size:11px;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">{{ $label }}</div>
        <div style="color:#c8ffde;font-family:Consolas,Menlo,monospace;font-size:14px;font-weight:bold;word-break:break-all;">{{ $value }}</div>
    </div>
@endforeach

<p style="margin:24px 0 8px;">Prefer a clean page you can copy from on your TV or phone?</p>
<a href="{{ $shareUrl }}" style="display:inline-block;background:#0044ff;color:#ffffff;text-decoration:none;font-weight:bold;padding:12px 22px;border-radius:10px;">Open credentials page</a>
<p style="margin:24px 0 0;color:#4a6a90;font-size:13px;">Need help setting up? Just reply to this email or open a ticket from your dashboard.</p>
@endsection
