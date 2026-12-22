@php $siteName = $site['site_name'] ?? 'GIO IPTV'; @endphp
@if(file_exists(public_path('logo.png')))
    <img src="{{ asset('logo.png') }}" alt="{{ $siteName }}" class="h-10 ml-1 w-auto object-contain">
@else
    <span class="flex items-center gap-2.5">
        <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-[#00aaff] to-[#0044ff] flex items-center justify-center"><x-icon.tv class="w-4 h-4 text-white" /></span>
        <span class="font-black text-white text-lg tracking-tight">{{ $siteName }}</span>
    </span>
@endif
