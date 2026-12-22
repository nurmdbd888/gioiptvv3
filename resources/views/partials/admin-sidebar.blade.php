<a href="{{ route('admin.dashboard') }}" class="px-5 py-4 border-b border-[rgba(0,170,255,0.08)] flex items-center gap-2.5">
    <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-[#00aaff] to-[#0044ff] flex items-center justify-center"><x-icon.tv class="w-4 h-4 text-white" /></span>
    <span class="font-black text-white text-sm">{{ $site['site_name'] ?? 'GIO IPTV' }} Admin</span>
</a>
<nav class="flex-1 overflow-y-auto py-3 px-2 space-y-4">
    @foreach($sections as $label => $items)
        <div>
            <p class="text-[#1e3050] text-xs font-bold uppercase tracking-widest px-2 mb-1">{{ $label }}</p>
            <div class="space-y-0.5">
                @foreach($items as [$route, $name, $icon, $pattern])
                    <a href="{{ route($route) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs($pattern) ? 'bg-[#0044ff]/20 text-[#30d0ff] border border-[#0044ff]/30' : 'text-[#4a6a90] hover:text-white hover:bg-white/5' }}">
                        <x-dynamic-component :component="'icon.' . $icon" class="w-4 h-4" /> {{ $name }}
                    </a>
                @endforeach
            </div>
        </div>
    @endforeach
</nav>
<div class="p-3 border-t border-[rgba(0,170,255,0.08)]">
    <div class="px-2 py-2 flex items-center gap-2">
        <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#0044ff] to-[#00aaff] flex items-center justify-center text-white text-xs font-bold">{{ strtoupper(substr($me->name, 0, 1)) }}</div>
        <div class="min-w-0"><p class="text-white text-xs font-semibold truncate">{{ $me->name }}</p><p class="text-[#2a4060] text-xs truncate">{{ $me->email }}</p></div>
    </div>
    <form method="POST" action="{{ route('logout') }}">@csrf
        <button class="flex items-center gap-2 w-full px-2 py-2 text-sm text-[#4a6a90] hover:text-red-400 rounded-lg hover:bg-red-400/5"><x-icon.log-out class="w-4 h-4" /> Sign out</button>
    </form>
</div>
