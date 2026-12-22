<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $guarded = [];

    protected $casts = [
        'price' => 'float',
        'start_date' => 'datetime',
        'expiry_date' => 'datetime',
        'credentials_sent' => 'boolean',
        'credentials_sent_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $o) {
            if (! $o->order_ref) {
                do {
                    $ref = 'GIO-' . date('ymd') . '-' . strtoupper(Str::random(4));
                } while (static::where('order_ref', $ref)->exists());
                $o->order_ref = $ref;
            }
            if (! $o->share_token) {
                $o->share_token = Str::random(40);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function renewals()
    {
        return $this->hasMany(Renewal::class)->latest();
    }

    /** Whole days left (negative when expired). */
    public function getDaysLeftAttribute(): int
    {
        return (int) ceil(($this->expiry_date->getTimestamp() - time()) / 86400);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date->isPast();
    }

    /** Status shown in the UI: a live order past its expiry date counts as expired. */
    public function getEffectiveStatusAttribute(): string
    {
        return in_array($this->status, ['active', 'trial']) && $this->is_expired ? 'expired' : $this->status;
    }

    public function getCountdownLabelAttribute(): string
    {
        if ($this->is_expired) {
            return 'Expired';
        }
        $secs = $this->expiry_date->getTimestamp() - time();
        if ($secs < 86400) {
            return max(1, (int) ceil($secs / 3600)) . ' hours left';
        }
        return $this->days_left . ' days left';
    }

    /** green / amber / orange / red */
    public function getTone(): string
    {
        $d = $this->days_left;
        if ($this->status === 'cancelled' || $this->status === 'suspended') {
            return 'gray';
        }
        if ($d <= 0) return 'red';
        if ($d <= 3) return 'red';
        if ($d <= 7) return 'orange';
        if ($d <= 30) return 'amber';
        return 'green';
    }

    /** Percentage of subscription time still remaining (0-100). */
    public function remainingPercent(): int
    {
        $total = max(1, $this->expiry_date->getTimestamp() - $this->start_date->getTimestamp());
        $left = max(0, $this->expiry_date->getTimestamp() - time());
        return (int) min(100, round($left / $total * 100));
    }

    public function hasCredentials(): bool
    {
        return $this->m3u_url || $this->xtream_username || $this->portal_url;
    }
}
