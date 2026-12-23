<?php

namespace App\Services;

use App\Models\Order;
use App\Support\Settings;

class Notifier
{
    public static function credentials(Order $order): bool
    {
        $order->loadMissing('user', 'plan');
        $site = Settings::get('site_name', 'GIO IPTV');

        $mail = MailTemplateRenderer::compose('credentials', 'Your ' . $site . ' credentials', 'emails.credentials', [
            'order' => $order,
            'siteName' => $site,
            'shareUrl' => url('/credentials/' . $order->share_token),
            'dashboardUrl' => url('/dashboard'),
            'name' => $order->user->name,
            'email' => $order->user->email,
        ]);

        $ok = ZeptoMail::send($order->user->email, $order->user->name, $mail['subject'], $mail['html'], 'credentials', 'credentials');

        if ($ok) {
            $order->update(['credentials_sent' => true, 'credentials_sent_at' => now()]);
        }
        return $ok;
    }

    public static function reminder(Order $order, int $days): bool
    {
        $order->loadMissing('user', 'plan');
        $site = Settings::get('site_name', 'GIO IPTV');

        $mail = MailTemplateRenderer::compose('renewal-reminder', $days <= 1
            ? 'Your ' . $site . ' subscription expires tomorrow'
            : 'Your ' . $site . ' subscription expires in ' . $days . ' days', 'emails.reminder', [
            'order' => $order,
            'days' => $days,
            'siteName' => $site,
            'dashboardUrl' => url('/dashboard'),
            'name' => $order->user->name,
            'email' => $order->user->email,
        ]);

        return ZeptoMail::send($order->user->email, $order->user->name, $mail['subject'], $mail['html'], 'renewal-reminder', 'renewal_reminder');
    }

    public static function ticketReply(\App\Models\Ticket $ticket, string $message): bool
    {
        $ticket->loadMissing('user');
        $site = Settings::get('site_name', 'GIO IPTV');

        $mail = MailTemplateRenderer::compose('ticket-reply', 'Re: ' . $ticket->subject . ' [' . $ticket->ticket_ref . ']', 'emails.ticket-reply', [
            'ticket' => $ticket,
            'body' => $message,
            'siteName' => $site,
            'ticketUrl' => url('/dashboard/tickets/' . $ticket->id),
            'name' => $ticket->user->name,
            'email' => $ticket->user->email,
        ]);

        return ZeptoMail::send($ticket->user->email, $ticket->user->name, $mail['subject'], $mail['html'], 'ticket-reply', 'ticket_reply');
    }
}
