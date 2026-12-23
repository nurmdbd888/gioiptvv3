<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Renewal extends Model
{
    protected $guarded = [];

    protected $casts = ['new_expiry' => 'datetime', 'price' => 'float'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
