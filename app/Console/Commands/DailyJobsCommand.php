<?php

namespace App\Console\Commands;

use App\Services\DailyJobs;
use Illuminate\Console\Command;

class DailyJobsCommand extends Command
{
    protected $signature = 'gio:daily';
    protected $description = 'Expire finished subscriptions and send renewal reminders';

    public function handle(): int
    {
        $r = DailyJobs::run();
        $this->info("Expired: {$r['expired']} | Reminders sent: {$r['reminders_sent']}");
        return self::SUCCESS;
    }
}
