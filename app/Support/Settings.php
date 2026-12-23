<?php

namespace App\Support;

use App\Models\Setting;

class Settings
{
    protected static ?array $cache = null;

    public static function all(): array
    {
        if (self::$cache === null) {
            try {
                self::$cache = Setting::pluck('value', 'key')->toArray();
            } catch (\Throwable $e) {
                self::$cache = []; // table may not exist yet (before migrate)
            }
        }
        return self::$cache;
    }

    public static function get(string $key, $default = null)
    {
        $v = self::all()[$key] ?? null;
        return ($v === null || $v === '') ? $default : $v;
    }

    public static function set(string $key, ?string $value): void
    {
        Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        self::$cache = null;
    }
}
