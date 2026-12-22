<?php

namespace App\Services;

use App\Models\MailTemplate;
use App\Support\Settings;

class MailTemplateRenderer
{
    public static function compose(string $slug, string $fallbackSubject, string $fallbackView, array $data): array
    {
        $template = MailTemplate::where('slug', $slug)->where('is_active', true)->first();

        if (! $template) {
            return [
                'subject' => $fallbackSubject,
                'html' => view($fallbackView, $data)->render(),
            ];
        }

        $values = [
            'site_name' => Settings::get('site_name', 'GIO IPTV'),
            'name' => $data['name'] ?? '',
            'email' => $data['email'] ?? '',
            'order_ref' => isset($data['order']) ? $data['order']->order_ref : '',
            'plan_name' => isset($data['order']) ? $data['order']->plan->name : '',
            'expiry_date' => isset($data['order']) ? $data['order']->expiry_date->format('d M Y') : '',
            'credentials_url' => $data['shareUrl'] ?? '',
            'dashboard_url' => $data['dashboardUrl'] ?? url('/dashboard'),
            'days' => $data['days'] ?? '',
            'ticket_ref' => $data['ticket']->ticket_ref ?? '',
            'ticket_subject' => $data['ticket']->subject ?? '',
            'ticket_url' => $data['ticketUrl'] ?? '',
            'message' => $data['body'] ?? '',
            'reset_url' => $data['url'] ?? '',
        ];

        $subject = self::replace($template->subject, $values);
        $body = self::replace($template->body, $values);

        return [
            'subject' => $subject,
            'html' => view('emails.custom', [
                'siteName' => $values['site_name'],
                'body' => $body,
            ])->render(),
        ];
    }

    private static function replace(string $text, array $values): string
    {
        foreach ($values as $key => $value) {
            $text = str_replace('{{' . $key . '}}', e((string) $value), $text);
        }
        return $text;
    }
}
