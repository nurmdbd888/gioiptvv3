<?php

namespace App\Support;

use App\Models\Plan;

class Pricing
{
    /** Data for the interactive pricing selector, built from the plans table. */
    public static function config(): array
    {
        $prices = ['REGULAR' => [], 'FOUR_K' => []];
        $trial = false;

        try {
            $plans = Plan::where('is_active', true)->orderBy('duration_months')->get();
        } catch (\Throwable $e) {
            $plans = collect();
        }

        foreach ($plans as $p) {
            if ($p->type === 'TRIAL') {
                $trial = true;
                continue;
            }
            if (isset($prices[$p->type])) {
                $prices[$p->type][(string) $p->duration_months] = (float) $p->price;
            }
        }

        if (! $prices['REGULAR'] && ! $prices['FOUR_K']) {
            $prices = [
                'REGULAR' => ['1' => 10, '3' => 25, '6' => 45, '12' => 80, '24' => 140],
                'FOUR_K' => ['1' => 15, '3' => 38, '6' => 68, '12' => 120, '24' => 210],
            ];
            $trial = true;
        }

        return [
            'prices' => $prices,
            'addon' => [
                'REGULAR' => (float) Settings::get('device_addon_regular', 5),
                'FOUR_K' => (float) Settings::get('device_addon_4k', 8),
            ],
            'trial' => $trial,
        ];
    }
}
