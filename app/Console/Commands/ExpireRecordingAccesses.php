<?php

namespace App\Console\Commands;

use App\Models\RecordingAccess;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ExpireRecordingAccesses extends Command
{
    protected $signature = 'recordings:expire-access';

    protected $description = 'Expire recording accesses whose access_expires_at has passed';

    public function handle(): int
    {
        $now = Carbon::now();

        $this->info("Expiring recording accesses at {$now->toDateTimeString()}");

        $expired = RecordingAccess::where('status', 'active')
            ->whereNotNull('access_expires_at')
            ->where('access_expires_at', '<=', $now)
            ->update(['status' => 'expired']);

        $this->info("Recording accesses expired: {$expired}");
        Log::info('recordings:expire-access completed', ['expired' => $expired]);

        return Command::SUCCESS;
    }
}
