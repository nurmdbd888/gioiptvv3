@php
    $channels = [
        ['beIN Sports', 'from-blue-600 to-blue-900', '⚽'], ['Netflix', 'from-red-700 to-black', '🎬'],
        ['Disney+', 'from-blue-800 to-indigo-900', '🏰'], ['NBC News', 'from-slate-700 to-slate-900', '📡'],
        ['ESPN', 'from-red-600 to-red-900', '🏆'], ['HBO Max', 'from-purple-700 to-purple-900', '🎭'],
        ['Sky Sports', 'from-sky-600 to-sky-900', '🏅'], ['Fox News', 'from-blue-700 to-blue-900', '📺'],
        ['BBC One', 'from-gray-700 to-gray-900', '🌐'], ['Al Jazeera', 'from-yellow-600 to-orange-800', '🌍'],
        ['MTV', 'from-yellow-500 to-orange-600', '🎵'], ['Discovery', 'from-teal-600 to-teal-900', '🔭'],
    ];
@endphp
<script>
window.pricingSelector = function (cfg) {
    return {
        cfg: cfg, server: 'REGULAR', duration: '3', devices: 1,
        init() {
            if (!this.durations.includes(this.duration)) { this.duration = this.durations[0] || '1'; }
        },
        get durations() {
            const k = Object.keys(this.cfg.prices[this.server]).sort((a, b) => a - b);
            return this.cfg.trial ? ['trial'].concat(k) : k;
        },
        label(d) { return d === 'trial' ? '24 Hr Trial' : (d === '1' ? '1 Month' : d + ' Months'); },
        setServer(s) {
            this.server = s;
            if (!this.durations.includes(this.duration)) { this.duration = this.durations.includes('3') ? '3' : this.durations[0]; }
        },
        get isTrial() { return this.duration === 'trial'; },
        get price() {
            if (this.isTrial) { return 0; }
            const base = this.cfg.prices[this.server][this.duration] || 0;
            return base + this.cfg.addon[this.server] * (this.devices - 1);
        },
        get perMonth() { return this.isTrial ? 0 : this.price / Number(this.duration); },
        saving(d) {
            if (d === 'trial' || d === '1') { return 0; }
            const p = this.cfg.prices[this.server];
            if (!p['1']) { return 0; }
            const s = Math.round((1 - p[d] / (p['1'] * Number(d))) * 100);
            return s > 0 ? s : 0;
        },
        get features() {
            return this.server === 'FOUR_K'
                ? ['4K Ultra HD', '10K+ Channels', 'VOD Library', 'Anti-freeze Tech', 'Priority Support', 'All Devices']
                : ['HD 1080p', '10K+ Channels', 'VOD Library', 'EPG Guide', '24/7 Support', 'All Devices'];
        },
        get url() { return @js(route('checkout')) + '?server=' + this.server + '&months=' + this.duration + '&devices=' + this.devices; },
    };
};
</script>

<div x-data="pricingSelector(@js($pricing))" class="grid grid-cols-1 lg:grid-cols-2 gap-6 max-w-6xl mx-auto items-start">

    {{-- LEFT: channel showcase --}}
    <div class="relative rounded-3xl overflow-hidden bg-[#0a0a1a] border border-white/10 min-h-[520px] flex flex-col">
        <div class="relative z-10 p-6 pb-3">
            <div class="flex items-center gap-2 mb-1">
                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                <span class="text-green-400 text-xs font-bold uppercase tracking-widest">Live now</span>
            </div>
            <h3 class="text-white text-2xl font-black">10,000+ Channels</h3>
            <p class="text-white/40 text-sm mt-1">Sports · Movies · News · Kids · Entertainment</p>
        </div>
        <div class="relative z-10 flex-1 p-6 pt-3">
            <div class="grid grid-cols-3 gap-2.5">
                @foreach($channels as [$name, $grad, $emoji])
                    <div class="rounded-xl bg-gradient-to-br {{ $grad }} p-3 flex flex-col items-center justify-center gap-1.5 aspect-square border border-white/5 hover:scale-105 transition-transform duration-200">
                        <span class="text-2xl">{{ $emoji }}</span>
                        <span class="text-white/80 text-[10px] font-bold text-center leading-tight">{{ $name }}</span>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="relative z-10 p-6 pt-0 flex items-end justify-center gap-4">
            @foreach([['Smart TV','w-20 h-12 rounded-md'],['Tablet','w-14 h-10 rounded'],['Mobile','w-8 h-14 rounded-lg'],['Laptop','w-20 h-12 rounded-t-md']] as [$dev,$cls])
                <div class="flex flex-col items-center gap-1">
                    <div class="{{ $cls }} bg-[#111] border-2 border-white/10 flex items-center justify-center"><span class="text-[9px] text-[#30d0ff] font-black">GIO</span></div>
                    <span class="text-white/30 text-[9px]">{{ $dev }}</span>
                </div>
            @endforeach
        </div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_30%_70%,rgba(0,68,255,0.14),transparent_60%)] pointer-events-none"></div>
    </div>

    {{-- RIGHT: configurator --}}
    <div class="rounded-3xl border border-white/10 bg-[#0a0a1a] overflow-hidden">
        <div class="h-px bg-gradient-to-r from-transparent via-[#0044ff] to-transparent"></div>
        <div class="p-7">
            <h2 class="text-white text-2xl font-black mb-1">Subscription Plan</h2>
            <p class="text-white/30 text-sm mb-6">Configure your perfect IPTV package</p>

            <div class="mb-7 pb-7 border-b border-white/5">
                <div class="flex items-baseline gap-2">
                    <span class="text-5xl font-black text-white" x-text="'$' + price.toFixed(2)"></span>
                    <span class="text-white/30 text-sm" x-show="!isTrial && duration !== '1'" x-text="'$' + perMonth.toFixed(2) + '/mo'"></span>
                </div>
                <div class="flex items-center gap-2 mt-2 flex-wrap">
                    <span x-show="isTrial" class="badge bg-green-500/20 text-green-400 border-green-500/30">FREE — no payment needed</span>
                    <span x-show="saving(duration) > 0" class="badge bg-blue-500/20 text-blue-400 border-blue-500/30" x-text="'Save ' + saving(duration) + '%'"></span>
                    <span x-show="devices > 1" class="badge bg-purple-500/20 text-purple-400 border-purple-500/30" x-text="devices + ' connections'"></span>
                </div>
            </div>

            <div class="mb-6">
                <p class="text-white/50 text-xs font-bold uppercase tracking-[2px] mb-3">Months</p>
                <div class="flex flex-wrap gap-2">
                    <template x-for="d in durations" :key="d">
                        <button type="button" x-on:click="duration = d"
                            class="px-4 py-2.5 rounded-xl border text-sm font-semibold transition"
                            :class="duration === d ? (d === 'trial' ? 'bg-green-500/20 border-green-500 text-green-400' : 'bg-[#0044ff]/20 border-[#0044ff] text-white') : 'bg-white/[0.03] border-white/10 text-white/50 hover:border-white/20 hover:text-white/80'">
                            <span x-text="label(d)"></span>
                            <span class="ml-1.5 text-[10px] text-green-400" x-show="saving(d) > 0 && duration !== d" x-text="'-' + saving(d) + '%'"></span>
                        </button>
                    </template>
                </div>
            </div>

            <div class="mb-6">
                <p class="text-white/50 text-xs font-bold uppercase tracking-[2px] mb-3">Number of devices</p>
                <div class="flex flex-wrap gap-2">
                    <template x-for="n in [1,2,3,4]" :key="n">
                        <button type="button" x-on:click="devices = n"
                            class="px-5 py-2.5 rounded-xl border text-sm font-semibold transition"
                            :class="devices === n ? 'bg-[#0044ff]/20 border-[#0044ff] text-white' : 'bg-white/[0.03] border-white/10 text-white/50 hover:border-white/20 hover:text-white/80'">
                            <span x-text="n + (n === 1 ? ' Device' : ' Devices')"></span>
                        </button>
                    </template>
                </div>
                <p class="text-white/25 text-xs mt-2" x-show="devices > 1 && !isTrial" x-text="'+$' + cfg.addon[server] + ' per extra device · ' + (devices - 1) + ' extra = +$' + (cfg.addon[server] * (devices - 1))"></p>
            </div>

            <div class="mb-8">
                <p class="text-white/50 text-xs font-bold uppercase tracking-[2px] mb-3">Server</p>
                <div class="flex gap-2">
                    <button type="button" x-on:click="setServer('REGULAR')" class="flex-1 py-3 rounded-xl border text-sm font-semibold transition"
                        :class="server === 'REGULAR' ? 'bg-[#0044ff]/20 border-[#0044ff] text-white' : 'bg-white/[0.03] border-white/10 text-white/50 hover:text-white/80'">
                        Regular HD<span class="block text-[10px] font-normal text-white/30">1080p</span>
                    </button>
                    <button type="button" x-on:click="setServer('FOUR_K')" class="flex-1 py-3 rounded-xl border text-sm font-semibold transition"
                        :class="server === 'FOUR_K' ? 'bg-orange-500/15 border-orange-500 text-orange-300' : 'bg-white/[0.03] border-white/10 text-white/50 hover:text-white/80'">
                        4K Ultra HD<span class="block text-[10px] font-normal text-white/30">Crystal clear</span>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-1.5 mb-8">
                <template x-for="f in features" :key="f">
                    <div class="flex items-center gap-1.5 text-xs text-white/40">
                        <svg class="w-3.5 h-3.5 text-[#30d0ff] flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        <span x-text="f"></span>
                    </div>
                </template>
            </div>

            <a :href="url" class="btn-primary w-full !py-4 !text-base">
                <x-icon.shopping-cart class="w-5 h-5" />
                <span x-text="isTrial ? 'Start free trial' : 'Order now — $' + price.toFixed(2)"></span>
            </a>
            <div class="flex items-center justify-center gap-4 mt-4 text-[10px] text-white/25">
                <span>✓ Instant setup</span><span>✓ Secure</span><span>✓ Cancel anytime</span>
            </div>
        </div>
        <div class="h-px bg-gradient-to-r from-transparent via-[#0044ff]/40 to-transparent"></div>
    </div>
</div>
