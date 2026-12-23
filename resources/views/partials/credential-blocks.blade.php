@php
    $blocks = [];
    if ($order->portal_url) $blocks['MAG portal'] = [['Portal URL', $order->portal_url]];
    $m = [];
    if ($order->m3u_url) $m[] = ['M3U playlist', $order->m3u_url];
    if ($order->epg_url) $m[] = ['EPG guide', $order->epg_url];
    if ($m) $blocks['M3U & EPG'] = $m;
    $x = [];
    if ($order->xtream_username) {
        $x[] = ['Any name', $order->xtream_name ?: ($site['site_name'] ?? 'GIO IPTV')];
        if ($order->xtream_host) $x[] = ['Host', $order->xtream_host];
        $x[] = ['Username', $order->xtream_username];
        if ($order->xtream_password) $x[] = ['Password', $order->xtream_password];
    }
    if ($x) $blocks['Xtream API'] = $x;
    $n = 0;
@endphp
@foreach($blocks as $title => $rows)
    <div class="card-dark overflow-hidden mb-4">
        <div class="px-5 py-3 border-b border-white/5 bg-white/[0.02]"><p class="text-[#30d0ff] text-xs font-bold uppercase tracking-wider">{{ $title }}</p></div>
        @foreach($rows as [$label, $value])
            @php $n++; @endphp
            <div class="px-5 py-4 border-b border-white/5 last:border-0">
                <p class="text-[#4a6a90] text-xs font-semibold uppercase tracking-wider mb-1">{{ $label }}</p>
                <div class="flex items-center justify-between gap-3">
                    <p class="font-mono text-sm font-bold text-[#c8ffde] break-all flex-1">{{ $value }}</p>
                    <button type="button" x-on:click="copy(@js($value), {{ $n }})" class="flex-shrink-0 text-xs px-3 py-1.5 rounded-lg border border-white/10 text-[#8ab4d4] hover:text-white hover:border-white/30 transition">
                        <span x-show="copied !== {{ $n }}">Copy</span><span x-show="copied === {{ $n }}" x-cloak class="text-green-400">Copied ✓</span>
                    </button>
                </div>
            </div>
        @endforeach
    </div>
@endforeach
