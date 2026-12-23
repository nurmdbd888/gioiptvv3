<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminNotification extends Model
{
    protected $guarded = [];

    protected $casts = ['is_read' => 'boolean'];

    public static function publish(string $title, ?string $message = null, ?string $link = null): void
    {
        static::create(['title' => $title, 'message' => $message, 'link' => $link]);
    }
}
