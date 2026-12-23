<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\MailTemplate;
use App\Models\Plan;
use App\Models\SeoPage;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account (change the password after the first login!)
        User::firstOrCreate(
            ['email' => 'admin@gioiptv.com'],
            ['name' => 'Administrator', 'password' => Hash::make('Admin@2025!'), 'role' => 'admin', 'is_active' => true]
        );

        // Plans
        if (Plan::count() === 0) {
            $std = "HD 1080p quality\n10,000+ live channels\nEPG programme guide\nM3U & Xtream support\n24/7 support";
            $fourK = "4K Ultra HD quality\n10,000+ live channels\nEPG programme guide\nM3U & Xtream support\nAnti-freeze technology\nPriority support";

            Plan::create(['name' => 'Free Trial (24 hours)', 'type' => 'TRIAL', 'duration_months' => 0, 'price' => 0, 'features' => $std, 'sort_order' => 0]);

            $regular = [1 => 10, 3 => 25, 6 => 45, 12 => 80, 24 => 140];
            $four = [1 => 15, 3 => 38, 6 => 68, 12 => 120, 24 => 210];

            foreach ($regular as $m => $price) {
                Plan::create(['name' => 'Regular HD - ' . $m . ($m === 1 ? ' Month' : ' Months'), 'type' => 'REGULAR', 'duration_months' => $m, 'price' => $price, 'features' => $std, 'is_featured' => $m === 12, 'sort_order' => $m]);
            }
            foreach ($four as $m => $price) {
                Plan::create(['name' => '4K Ultra HD - ' . $m . ($m === 1 ? ' Month' : ' Months'), 'type' => 'FOUR_K', 'duration_months' => $m, 'price' => $price, 'features' => $fourK, 'is_featured' => $m === 12, 'sort_order' => 100 + $m]);
            }
        }

        // Settings
        $defaults = [
            'site_name' => 'GIO IPTV',
            'site_tagline' => 'Premium IPTV. 10,000+ channels in HD and 4K, on every screen you own.',
            'footer_text' => '© ' . date('Y') . ' GIO IPTV. All rights reserved.',
            'device_addon_regular' => '5',
            'device_addon_4k' => '8',
            'zeptomail_host' => 'api.zeptomail.com',
            'tawk_property_id' => '638106cbdaff0e1306d97260',
            'tawk_widget_id' => '1gio0533n',
        ];
        foreach ($defaults as $k => $v) {
            Setting::firstOrCreate(['key' => $k], ['value' => $v]);
        }

        // Starter templates for the admin Mail Center.
        $mailTemplates = [
            [
                'name' => 'Welcome email',
                'slug' => 'welcome-email',
                'subject' => 'Welcome to {{site_name}}',
                'body' => '<h1 style="margin:0 0 8px;color:#ffffff;font-size:22px;">Welcome, {{name}}</h1><p style="margin:0;">Thanks for joining {{site_name}}. We are here if you need help getting started.</p>',
            ],
            [
                'name' => 'Renewal reminder',
                'slug' => 'renewal-reminder',
                'subject' => 'Your {{site_name}} subscription is coming up for renewal',
                'body' => '<h1 style="margin:0 0 8px;color:#ffffff;font-size:22px;">Your subscription is coming up for renewal</h1><p style="margin:0;">Hi {{name}}, please contact support if you need help renewing your subscription.</p>',
            ],
            [
                'name' => 'Credentials delivery',
                'slug' => 'credentials',
                'subject' => 'Your {{site_name}} credentials',
                'body' => '<h1 style="margin:0 0 8px;color:#ffffff;font-size:22px;">Your credentials are ready</h1><p style="margin:0 0 16px;">Hi {{name}}, your {{plan_name}} subscription is active until {{expiry_date}}.</p><p><a href="{{credentials_url}}" style="color:#30d0ff;">View your secure credentials</a></p>',
            ],
            [
                'name' => 'Ticket reply',
                'slug' => 'ticket-reply',
                'subject' => 'Re: {{ticket_subject}} [{{ticket_ref}}]',
                'body' => '<h1 style="margin:0 0 8px;color:#ffffff;font-size:22px;">Support replied to your ticket</h1><p style="margin:0 0 16px;">Hi {{name}},</p><p style="margin:0 0 16px;">{{message}}</p><p><a href="{{ticket_url}}" style="color:#30d0ff;">View the ticket</a></p>',
            ],
            [
                'name' => 'Password reset',
                'slug' => 'password-reset',
                'subject' => 'Reset your password - {{site_name}}',
                'body' => '<h1 style="margin:0 0 8px;color:#ffffff;font-size:22px;">Reset your password</h1><p style="margin:0 0 16px;">Hi {{name}}, click the button below to choose a new password.</p><p><a href="{{reset_url}}" style="color:#30d0ff;">Reset password</a></p>',
            ],
        ];
        foreach ($mailTemplates as $template) {
            MailTemplate::firstOrCreate(['slug' => $template['slug']], $template);
        }

        // SEO
        $seo = [
            'home' => ['GIO IPTV - Premium IPTV with 10,000+ HD & 4K channels', 'Stream 10,000+ live channels in HD and 4K. Instant activation, all devices, 24/7 support.'],
            'pricing' => ['IPTV Plans & Pricing - GIO IPTV', 'Choose Regular HD or 4K, 1 to 24 months and up to 4 devices. Simple pricing, instant setup.'],
            'blog' => ['IPTV Guides & News - GIO IPTV', 'Setup guides, device tutorials and IPTV news.'],
        ];
        foreach ($seo as $page => [$title, $desc]) {
            SeoPage::firstOrCreate(['page' => $page], ['meta_title' => $title, 'meta_description' => $desc]);
        }

        // Sample blog post
        if (BlogPost::count() === 0) {
            BlogPost::create([
                'title' => 'How to set up IPTV on a Firestick in 5 minutes',
                'slug' => 'how-to-set-up-iptv-on-firestick',
                'excerpt' => 'A quick step-by-step guide to installing an IPTV player on an Amazon Firestick and adding your credentials.',
                'content' => '<p>Setting up IPTV on a Fire TV Stick takes only a few minutes.</p><h2>1. Install a player</h2><p>Open the Amazon Appstore, search for an IPTV player app and install it.</p><h2>2. Add your credentials</h2><p>Open the app, choose <strong>Add playlist</strong> and paste your M3U link, or enter your Xtream host, username and password from your credentials email.</p><h2>3. Start watching</h2><p>Wait for the channel list to load, pick a channel and enjoy.</p>',
                'category' => 'Setup guide',
                'tags' => 'firestick, setup, guide',
                'status' => 'published',
                'published_at' => now(),
            ]);
        }
    }
}
