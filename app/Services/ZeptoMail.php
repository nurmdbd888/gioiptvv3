<?php

namespace App\Services;

use App\Models\MailLog;
use App\Support\Settings;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;

class ZeptoMail
{
    public static function send(string $to, string $name, string $subject, string $html, ?string $templateSlug = null, ?string $event = null): bool
    {
        $log = MailLog::create([
            'recipient_email' => $to,
            'recipient_name' => $name,
            'subject' => $subject,
            'template_slug' => $templateSlug,
            'event' => $event,
            'status' => 'sending',
        ]);
        $log->update(['encrypted_payload' => Crypt::encryptString(json_encode([
            'to' => $to,
            'name' => $name,
            'subject' => $subject,
            'html' => $html,
            'template_slug' => $templateSlug,
            'event' => $event,
        ], JSON_THROW_ON_ERROR))]);

        $token = trim((string) Settings::get('zeptomail_token'));
        $from = trim((string) Settings::get('zeptomail_from_email'));

        if ($token === '' || $from === '') {
            Log::warning('ZeptoMail is not configured (token / from email missing).');
            $log->update(['status' => 'failed', 'error_message' => 'ZeptoMail token or sender address is missing.']);
            return false;
        }

        if (! str_starts_with($token, 'Zoho-enczapikey')) {
            $token = 'Zoho-enczapikey ' . $token;
        }

        $host = preg_replace('#^https?://#', '', rtrim((string) Settings::get('zeptomail_host', 'api.zeptomail.com'), '/'));

        try {
            $res = Http::withHeaders([
                'Authorization' => $token,
                'Accept' => 'application/json',
            ])->timeout(20)->post("https://{$host}/v1.1/email", [
                'from' => [
                    'address' => $from,
                    'name' => Settings::get('zeptomail_from_name', Settings::get('site_name', 'GIO IPTV')),
                ],
                'to' => [['email_address' => ['address' => $to, 'name' => $name]]],
                'subject' => $subject,
                'htmlbody' => $html,
            ]);

            if ($res->successful()) {
                $log->update(['status' => 'sent', 'sent_at' => now()]);
                return true;
            }
            Log::error('ZeptoMail error ' . $res->status() . ': ' . $res->body());
            $log->update(['status' => 'failed', 'error_message' => 'ZeptoMail returned HTTP ' . $res->status() . '.']);
        } catch (\Throwable $e) {
            Log::error('ZeptoMail exception: ' . $e->getMessage());
            $log->update(['status' => 'failed', 'error_message' => $e->getMessage()]);
        }
        return false;
    }
}
