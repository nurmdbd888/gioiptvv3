@extends('layouts.admin')
@section('title', 'Settings')

@section('content')
@php $v = fn ($k, $d = '') => old($k, $s[$k] ?? $d); @endphp
<div class="max-w-3xl" x-data="{ tab: 'general' }">
<h1 class="text-2xl font-black text-white mb-6">Settings</h1>
<div class="flex gap-1 mb-6 bg-[#0d1624] p-1 rounded-xl border border-[rgba(0,170,255,0.1)] overflow-x-auto">
    @foreach(['general' => 'General', 'hero' => 'Hero & Media', 'pricing' => 'Pricing', 'payments' => 'Payments', 'email' => 'Email', 'integrations' => 'Integrations', 'seo' => 'SEO defaults'] as $k => $l)
        <button type="button" x-on:click="tab = '{{ $k }}'" class="flex-1 py-2 px-3 rounded-lg text-sm font-medium whitespace-nowrap" :class="tab === '{{ $k }}' ? 'bg-[#0044ff] text-white' : 'text-[#4a6a90] hover:text-white'">{{ $l }}</button>
    @endforeach
</div>

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="card-dark p-6 space-y-5">
    @csrf @method('PUT')

    <div x-show="tab === 'general'" class="space-y-5">
        <div><label class="label-dark">Site name</label><input name="site_name" value="{{ $v('site_name', 'GIO IPTV') }}" class="input-dark"></div>
        <div><label class="label-dark">Tagline</label><input name="site_tagline" value="{{ $v('site_tagline') }}" class="input-dark"></div>
        <div><label class="label-dark">Support email</label><input type="email" name="support_email" value="{{ $v('support_email') }}" class="input-dark"></div>
        <div><label class="label-dark">WhatsApp number</label><input name="support_whatsapp" value="{{ $v('support_whatsapp') }}" class="input-dark" placeholder="+8801XXXXXXXXX"></div>
        <div><label class="label-dark">Footer text</label><input name="footer_text" value="{{ $v('footer_text') }}" class="input-dark"></div>
        <p class="text-xs text-[#4a6a90]">Logo: put a file named <code class="text-[#30d0ff]">logo.png</code> in the <code class="text-[#30d0ff]">public</code> folder and it replaces the text logo everywhere.</p>
    </div>

    <div x-show="tab === 'hero'" x-cloak class="space-y-5">
        <div class="p-4 bg-[#080c18] rounded-xl border border-[rgba(0,170,255,0.1)]">
            <p class="text-white text-sm font-semibold">Homepage hero content</p>
            <p class="text-[#4a6a90] text-xs mt-1">Edit the text shown above the pricing section. Leave a field blank to use the built-in default.</p>
        </div>
        <div><label class="label-dark">Eyebrow / badge text</label><input name="hero_eyebrow" value="{{ $v('hero_eyebrow', '50,000+ subscribers streaming right now') }}" class="input-dark" maxlength="120"></div>
        <div><label class="label-dark">Hero headline</label><textarea name="hero_title" rows="2" class="input-dark resize-none" maxlength="180" placeholder="Television reimagined.">{{ $v('hero_title', 'Television reimagined.') }}</textarea><p class="text-xs text-[#2a4060] mt-1">Use a line break where you want the headline to split.</p></div>
        <div><label class="label-dark">Hero description</label><textarea name="hero_subtitle" rows="3" class="input-dark resize-none" maxlength="500">{{ $v('hero_subtitle', '10,000+ channels in HD and 4K Ultra HD, delivered to every screen you own. Instantly.') }}</textarea></div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><label class="label-dark">Primary button text</label><input name="hero_primary_cta" value="{{ $v('hero_primary_cta', 'View plans & pricing') }}" class="input-dark" maxlength="80"></div>
            <div><label class="label-dark">Secondary button text</label><input name="hero_secondary_cta" value="{{ $v('hero_secondary_cta', 'Start free trial →') }}" class="input-dark" maxlength="80"></div>
        </div>
        <div>
            <label class="label-dark">Hero image</label>
            <input type="file" name="hero_image" accept="image/jpeg,image/png,image/webp,image/avif" class="input-dark file:mr-3 file:rounded-lg file:border-0 file:bg-[#0044ff] file:px-3 file:py-2 file:text-white">
            <p class="text-xs text-[#2a4060] mt-1">JPG, PNG, WebP or AVIF, maximum 5 MB. Use an image you own or have permission to use.</p>
        </div>
        @if(!empty($s['hero_image']))
            <div class="flex items-center gap-4 p-3 bg-[#080c18] rounded-xl border border-[rgba(0,170,255,0.1)]">
                <img src="{{ asset(ltrim($s['hero_image'], '/')) }}" alt="Current hero image" class="w-28 h-16 object-cover rounded-lg">
                <div class="flex-1"><p class="text-white text-sm font-semibold">Current hero image</p><p class="text-[#4a6a90] text-xs break-all">{{ $s['hero_image'] }}</p></div>
                <label class="text-xs text-red-300 flex items-center gap-2"><input type="checkbox" name="hero_remove_image" value="1"> Remove</label>
            </div>
        @endif
    </div>

    <div x-show="tab === 'pricing'" x-cloak class="space-y-5">
        <p class="text-sm text-[#4a6a90]">Base prices come from <a href="{{ route('admin.plans.index') }}" class="text-[#30d0ff] hover:underline">Plans</a>. Here you set the price of each extra device (per billing period).</p>
        <div class="grid grid-cols-2 gap-4">
            <div><label class="label-dark">Extra device, Regular HD ($)</label><input type="number" step="0.01" min="0" name="device_addon_regular" value="{{ $v('device_addon_regular', 5) }}" class="input-dark"></div>
            <div><label class="label-dark">Extra device, 4K ($)</label><input type="number" step="0.01" min="0" name="device_addon_4k" value="{{ $v('device_addon_4k', 8) }}" class="input-dark"></div>
        </div>
    </div>

    <div x-show="tab === 'payments'" x-cloak class="space-y-5">
        <div class="p-4 bg-[#080c18] rounded-xl border border-[rgba(0,170,255,0.1)]">
            <p class="text-white text-sm font-semibold">Payment configuration</p>
            <p class="text-[#4a6a90] text-xs mt-1">These settings prepare checkout for your payment provider. Orders remain pending until you verify payment or connect an automated gateway.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><label class="label-dark">Provider name</label><input name="payment_provider" value="{{ $v('payment_provider', 'Manual payment') }}" class="input-dark" placeholder="Stripe, PayPal, bKash or Manual payment"></div>
            <div><label class="label-dark">Currency code</label><input name="payment_currency" value="{{ $v('payment_currency', 'USD') }}" class="input-dark" maxlength="8" placeholder="USD"></div>
        </div>
        <div><label class="label-dark">Payment instructions</label><textarea name="payment_instructions" rows="5" class="input-dark resize-none" maxlength="2000" placeholder="Tell customers how to pay and what reference to send.">{{ $v('payment_instructions') }}</textarea></div>
        <div><label class="label-dark">Payment support contact</label><input name="payment_contact" value="{{ $v('payment_contact') }}" class="input-dark" placeholder="WhatsApp number or payment email"></div>
    </div>

    <div x-show="tab === 'email'" x-cloak class="space-y-5">
        <div class="p-4 bg-amber-400/10 border border-amber-400/20 rounded-xl text-sm text-amber-300">Credentials, renewal reminders, password resets and ticket replies are sent through <strong>ZeptoMail</strong>. Create a Mail Agent at zeptomail.com and copy its Send Mail token here.</div>
        <div><label class="label-dark">Send Mail token {{ $hasToken ? '(saved — leave blank to keep it)' : '' }}</label><input type="password" name="zeptomail_token" autocomplete="new-password" class="input-dark" placeholder="{{ $hasToken ? '••••••••••••' : 'Zoho-enczapikey …' }}"></div>
        <div><label class="label-dark">From email (must be a verified sender domain)</label><input type="email" name="zeptomail_from_email" value="{{ $v('zeptomail_from_email') }}" class="input-dark" placeholder="info@yourdomain.com"></div>
        <div><label class="label-dark">From name</label><input name="zeptomail_from_name" value="{{ $v('zeptomail_from_name') }}" class="input-dark" placeholder="GIO IPTV"></div>
        <div><label class="label-dark">API host</label><input name="zeptomail_host" value="{{ $v('zeptomail_host', 'api.zeptomail.com') }}" class="input-dark"><p class="text-xs text-[#2a4060] mt-1">Use api.zeptomail.eu or api.zeptomail.in if your ZeptoMail account is in those regions.</p></div>
    </div>

    <div x-show="tab === 'integrations'" x-cloak class="space-y-5">
        <div><label class="label-dark">Tawk.to property ID</label><input name="tawk_property_id" value="{{ $v('tawk_property_id') }}" class="input-dark" placeholder="5f1234567890123456789012"></div>
        <div><label class="label-dark">Tawk.to widget ID</label><input name="tawk_widget_id" value="{{ $v('tawk_widget_id', 'default') }}" class="input-dark"></div>
        <div><label class="label-dark">Google Analytics ID</label><input name="google_analytics_id" value="{{ $v('google_analytics_id') }}" class="input-dark" placeholder="G-XXXXXXXXXX"></div>
        <div class="p-4 bg-[#080c18] rounded-xl border border-[rgba(0,170,255,0.1)]">
            <p class="text-white text-sm font-semibold mb-1">Cron job (cPanel → Cron Jobs → once per minute)</p>
            <code class="text-xs text-green-400 break-all block">* * * * * cd /home/USER/gio-iptv &amp;&amp; php artisan schedule:run &gt;&gt; /dev/null 2&gt;&amp;1</code>
            <p class="text-xs text-[#4a6a90] mt-2">Or, if you can only use URLs: <code class="text-green-400">curl -s "{{ url('/cron/daily') }}?secret=YOUR_CRON_SECRET"</code> once a day.</p>
        </div>
    </div>

    <div x-show="tab === 'seo'" x-cloak class="space-y-5">
        <div><label class="label-dark">Default OG image URL</label><input name="default_og_image" value="{{ $v('default_og_image') }}" class="input-dark"></div>
        <div><label class="label-dark">Default meta description</label><textarea name="default_meta_description" rows="3" class="input-dark resize-none">{{ $v('default_meta_description') }}</textarea></div>
        <div><label class="label-dark">Default keywords</label><input name="default_meta_keywords" value="{{ $v('default_meta_keywords') }}" class="input-dark"></div>
    </div>

    <button class="btn-primary">Save settings</button>
</form>

<form method="POST" action="{{ route('admin.settings.test') }}" x-show="tab === 'email'" x-cloak class="card-dark p-6 mt-5">
    @csrf
    <label class="label-dark">Send a test email (save settings first)</label>
    <div class="flex gap-3"><input type="email" name="to" required placeholder="you@example.com" class="input-dark flex-1"><button class="btn-outline flex-shrink-0"><x-icon.send class="w-4 h-4" /> Send test</button></div>
</form>
</div>
@endsection
