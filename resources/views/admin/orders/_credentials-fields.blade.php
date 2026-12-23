@php $v = fn ($k) => old($k, $order->{$k} ?? ''); @endphp
<div class="space-y-3">
    <div><label class="label-dark">Portal URL (MAG)</label><input name="portal_url" value="{{ $v('portal_url') }}" class="input-dark font-mono" placeholder="http://server:port/c/"></div>
    <div><label class="label-dark">M3U playlist URL</label><input name="m3u_url" value="{{ $v('m3u_url') }}" class="input-dark font-mono" placeholder="http://server:port/get.php?username=…"></div>
    <div><label class="label-dark">EPG guide URL</label><input name="epg_url" value="{{ $v('epg_url') }}" class="input-dark font-mono" placeholder="http://server:port/xmltv.php?username=…"></div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div><label class="label-dark">Xtream host</label><input name="xtream_host" value="{{ $v('xtream_host') }}" class="input-dark font-mono"></div>
        <div><label class="label-dark">Any name</label><input name="xtream_name" value="{{ old('xtream_name', $order->xtream_name ?? ($site['site_name'] ?? 'GIO IPTV')) }}" class="input-dark"></div>
        <div><label class="label-dark">Xtream username</label><input name="xtream_username" value="{{ $v('xtream_username') }}" class="input-dark font-mono"></div>
        <div><label class="label-dark">Xtream password</label><input name="xtream_password" value="{{ $v('xtream_password') }}" class="input-dark font-mono"></div>
    </div>
    <div><label class="label-dark">Internal notes (admin only)</label><textarea name="notes" rows="2" class="input-dark resize-none">{{ $v('notes') }}</textarea></div>
</div>
