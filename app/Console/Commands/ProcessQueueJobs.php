<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ProcessQueueJobs extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'queue:process-once 
                            {--queue=default : The name of the queue to work}
                            {--timeout=60 : The number of seconds a job may run}';

    /**
     * The console command description.
     */
    protected $description = 'Process queue jobs once (for cron-based execution on shared hosting)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Processing queued jobs...');
        
        // Process jobs with timeout
        Artisan::call('queue:work', [
            '--queue' => $this->option('queue'),
            '--stop-when-empty' => true,
            '--timeout' => $this->option('timeout'),
            '--tries' => 3,
            '--max-time' => 55, // Slightly less than cron interval
        ]);
        
        $this->info('Queue processing completed.');
        
        return Command::SUCCESS;
    }
}
