@extends('emails.layout')

@section('body')
<h1 style="margin:0 0 8px;color:#ffffff;font-size:22px;">Your subscription is ending {{ $days <= 1 ? 'tomorrow' : 'in ' . $days . ' days' }}</h1>
<p style="margin:0 0 16px;">Hi {{ explode(' ', $order->user->name)[0] }}, your <strong style="color:#ffffff;">{{ $order->plan->name }}</strong> subscription ({{ $order->order_ref }}) expires on <strong style="color:#f59e0b;">{{ $order->expiry_date->format('d M Y') }}</strong>.</p>
<p style="margin:0 0 24px;">Renew before then so your channels keep working without interruption.</p>
<a href="{{ $dashboardUrl }}" style="display:inline-block;background:#0044ff;color:#ffffff;text-decoration:none;font-weight:bold;padding:12px 22px;border-radius:10px;">Go to my dashboard</a>
@endsection
