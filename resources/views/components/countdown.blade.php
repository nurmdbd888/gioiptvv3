@props(['order', 'size' => 96, 'text' => true])
@php
    $colors = ['green' => '#22c55e', 'amber' => '#f59e0b', 'orange' => '#f97316', 'red' => '#ef4444', 'gray' => '#64748b'];
    $c = $colors[$order->getTone()];
    $stroke = max(4, (int) round($size / 14));
    $r = ($size - $stroke) / 2;
    $circ = 2 * M_PI * $r;
    $pct = $order->is_expired ? 0 : $order->remainingPercent();
    $off = $circ * (1 - $pct / 100);
@endphp
<div class="inline-flex flex-col items-center">
    <div class="relative" style="width:{{ $size }}px;height:{{ $size }}px">
        <svg width="{{ $size }}" height="{{ $size }}" class="-rotate-90">
            <circle cx="{{ $size / 2 }}" cy="{{ $size / 2 }}" r="{{ $r }}" stroke="rgba(255,255,255,0.08)" stroke-width="{{ $stroke }}" fill="none"/>
            <circle cx="{{ $size / 2 }}" cy="{{ $size / 2 }}" r="{{ $r }}" stroke="{{ $c }}" stroke-width="{{ $stroke }}" fill="none" stroke-linecap="round" stroke-dasharray="{{ $circ }}" stroke-dashoffset="{{ $off }}"/>
        </svg>
        <div class="absolute inset-0 flex flex-col items-center justify-center">
            <span class="font-black text-white leading-none" style="font-size:{{ round($size / 3.4) }}px">{{ $order->is_expired ? 0 : max(0, $order->days_left) }}</span>
            @if($size >= 80)<span class="text-[10px] text-[#4a6a90] mt-0.5">days</span>@endif
        </div>
    </div>
    @if($text)<span class="mt-2 text-xs font-semibold" style="color:{{ $c }}">{{ $order->countdown_label }}</span>@endif
</div>
