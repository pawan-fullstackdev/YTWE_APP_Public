<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class RunAutomation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'automation:run';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run all scheduled automation (Triggered by Secure Remote Cron)';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        Log::info('Cron started (automation:run)');

        // Run the standard Laravel Scheduler checking for due tasks
        // We pass NullOutput to ensure sub-commands don't print to stdout
        $this->call('schedule:run', [], new \Symfony\Component\Console\Output\NullOutput());

        Log::info('Cron finished (automation:run)');

        return 0;
    }
}
