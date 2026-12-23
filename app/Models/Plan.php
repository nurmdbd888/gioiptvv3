<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $guarded = [];

    protected $casts = [
        'price' => 'float',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function featureList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->features))));
    }

    /** Expiry date for a subscription starting at $start. A trial lasts 24 hours. */
    public function expiryFrom(Carbon $start): Carbon
    {
        $start = $start->copy();
        return $this->duration_months > 0 ? $start->addMonthsNoOverflow($this->duration_months) : $start->addDay();
    }

    public function typeLabel(): string
    {
        return ['TRIAL' => 'Trial', 'REGULAR' => 'Regular HD', 'FOUR_K' => '4K'][$this->type] ?? $this->type;
    }
}
