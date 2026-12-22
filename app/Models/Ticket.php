<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function messages()
    {
        return $this->hasMany(TicketMessage::class)->oldest();
    }

    public function latestMessage()
    {
        return $this->hasOne(TicketMessage::class)->latestOfMany();
    }

    public static function makeRef(): string
    {
        do {
            $ref = 'TKT-' . strtoupper(\Illuminate\Support\Str::random(6));
        } while (static::where('ticket_ref', $ref)->exists());
        return $ref;
    }
}
