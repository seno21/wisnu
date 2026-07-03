<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use Illuminate\Console\Command;

class CleanActivityLogs extends Command
{
    protected $signature = 'activitylog:clean';

    protected $description = 'Delete activity logs older than 1 week';

    public function handle(): void
    {
        $deleted = ActivityLog::where('created_at', '<', now()->subWeek())->delete();

        $this->info("Deleted {$deleted} old activity log(s).");
    }
}
