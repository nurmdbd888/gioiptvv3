<?php

namespace App\Services;

use App\Models\Order;

class DailyJobs
{
    /** Marks finished subscriptions as expired and sends 7/3/1-day renewal reminders. */
    public static function run(): array
    {
        $expired = Order::whereIn('status', ['active', 'trial'])
            ->where('expiry_date', '<=', now())
            ->update(['status' => 'expired']);

        $sent = 0;
        foreach ([7, 3, 1] as $d) {
            $orders = Order::with('user', 'plan')
                ->where('status', 'active')
                ->where('expiry_date', '>', now()->addDays($d - 1))
                ->where('expiry_date', '<=', now()->addDays($d))
                ->where(function ($q) use ($d) {
                    $q->whereNull('last_reminder_days')->orWhere('last_reminder_days', '>', $d);
                })
                ->get();

            foreach ($orders as $order) {
                if (Notifier::reminder($order, $d)) {
                    $order->update(['last_reminder_days' => $d]);
                    $sent++;
                }
            }
        }

        return ['expired' => $expired, 'reminders_sent' => $sent];
    }
}
