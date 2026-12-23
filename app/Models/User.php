<?php

namespace App\Models;

use App\Services\ZeptoMail;
use App\Services\MailTemplateRenderer;
use App\Support\Settings;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $guarded = [];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    /** Password reset email goes through ZeptoMail instead of SMTP. */
    public function sendPasswordResetNotification($token): void
    {
        $url = url(route('password.reset', ['token' => $token, 'email' => $this->email], false));
        $site = Settings::get('site_name', 'GIO IPTV');
        $mail = MailTemplateRenderer::compose('password-reset', 'Reset your password - ' . $site, 'emails.password-reset', [
            'url' => $url,
            'siteName' => $site,
            'name' => $this->name,
            'email' => $this->email,
        ]);
        ZeptoMail::send($this->email, $this->name, $mail['subject'], $mail['html'], 'password-reset', 'password_reset');
    }
}
