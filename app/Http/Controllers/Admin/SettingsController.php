<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ZeptoMail;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingsController extends Controller
{
    private const KEYS = [
        'site_name', 'site_tagline', 'support_email', 'support_whatsapp', 'footer_text',
        'device_addon_regular', 'device_addon_4k',
        'payment_provider', 'payment_currency', 'payment_instructions', 'payment_contact',
        'zeptomail_host', 'zeptomail_from_email', 'zeptomail_from_name',
        'tawk_property_id', 'tawk_widget_id', 'google_analytics_id',
        'default_og_image', 'default_meta_description', 'default_meta_keywords',
        'hero_eyebrow', 'hero_title', 'hero_subtitle', 'hero_primary_cta', 'hero_secondary_cta',
    ];

    public function index()
    {
        return view('admin.settings', ['s' => Settings::all(), 'hasToken' => (bool) Settings::get('zeptomail_token')]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'hero_eyebrow' => ['nullable', 'string', 'max:120'],
            'hero_title' => ['nullable', 'string', 'max:180'],
            'hero_subtitle' => ['nullable', 'string', 'max:500'],
            'hero_primary_cta' => ['nullable', 'string', 'max:80'],
            'hero_secondary_cta' => ['nullable', 'string', 'max:80'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],
            'payment_provider' => ['nullable', 'string', 'max:80'],
            'payment_currency' => ['nullable', 'string', 'max:8'],
            'payment_instructions' => ['nullable', 'string', 'max:2000'],
            'payment_contact' => ['nullable', 'string', 'max:120'],
        ]);

        foreach (self::KEYS as $key) {
            if ($request->has($key)) {
                Settings::set($key, $request->input($key));
            }
        }

        if ($request->boolean('hero_remove_image')) {
            $this->removeHeroImage(Settings::get('hero_image'));
            Settings::set('hero_image', null);
        }

        if ($request->hasFile('hero_image')) {
            $file = $request->file('hero_image');
            $directory = public_path('uploads/hero');
            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            $old = Settings::get('hero_image');
            $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
            $file->move($directory, $filename);
            Settings::set('hero_image', '/uploads/hero/' . $filename);
            $this->removeHeroImage($old);
        }

        // The API token is only overwritten when a new one is typed in.
        if (filled($request->input('zeptomail_token'))) {
            Settings::set('zeptomail_token', trim($request->input('zeptomail_token')));
        }
        return back()->with('status', 'Settings saved.');
    }

    public function testEmail(Request $request)
    {
        $data = $request->validate(['to' => ['required', 'email']]);
        $site = Settings::get('site_name', 'GIO IPTV');
        $html = view('emails.test', ['siteName' => $site])->render();
        $ok = ZeptoMail::send($data['to'], $data['to'], 'Test email - ' . $site, $html);

        return back()->with($ok ? 'status' : 'error', $ok
            ? 'Test email sent to ' . $data['to']
            : 'Sending failed. Check the token, from address and API host, then see storage/logs/laravel.log.');
    }

    private function removeHeroImage(?string $path): void
    {
        if (! $path || ! str_starts_with($path, '/uploads/hero/')) {
            return;
        }

        $file = public_path(ltrim($path, '/'));
        if (is_file($file)) {
            unlink($file);
        }
    }
}
