<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\BackupNotificationMail;
use Carbon\Carbon;

class SourceCodeBackup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'code:backup {--notify : Send email notification after backup}';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Create a compressed backup of the source code (app, routes, etc.)';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('???? Starting source code backup...');

        // 1. Prepare directories
        $backupDir = storage_path('app/backups');
        if (!file_exists($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $filename = "code-backup-{$timestamp}.tar.gz";
        $outputPath = $backupDir . '/' . $filename;
        
        // 2. Define Command (tar with exclusions)
        // We exclude vendor, node_modules, storage/backups, .git, and large temporary files
        $rootPath = base_path();
        
        $exclusions = [
            './vendor',
            './node_modules',
            './storage/app/backups',
            './storage/framework/cache/data',
            './storage/framework/sessions',
            './storage/framework/views',
            './storage/logs',
            './.git',
            './.env.backup',
            './*.tar.gz',
            './*.zip',
            './*.sql'
        ];

        $excludeString = '';
        foreach ($exclusions as $exclude) {
            $excludeString .= " --exclude=" . escapeshellarg($exclude);
        }

        // Use tar -czf [output] [excludes] [source]
        // Often placing excludes before the target directory '.' works best
        $command = "cd " . escapeshellarg($rootPath) . " && tar " . $excludeString . " -czf " . escapeshellarg($outputPath) . " . 2>&1";

        $this->info("Creating archive: {$filename}");
        
        $output = [];
        $returnCode = null;
        exec($command, $output, $returnCode);

        if ($returnCode !== 0) {
            $errorMsg = implode("\n", $output);
            Log::error("Source code backup failed: " . $errorMsg);
            $this->error("??? Backup failed: " . $errorMsg);
            return 1;
        }

        $size = filesize($outputPath);
        $this->info("??? Backup created successfully: {$filename}");
        $this->info("???? Size: " . $this->formatBytes($size));

        // 3. Cleanup old backups (keep last 7)
        $this->cleanupOldBackups($backupDir);

        // 4. Send Notification if requested
        if ($this->option('notify')) {
            $this->sendNotification($filename, $size);
        }

        return 0;
    }

    private function cleanupOldBackups($backupDir)
    {
        $files = glob($backupDir . '/code-backup-*.tar.gz');
        
        if (count($files) <= 7) {
            return;
        }

        // Sort by modification time (oldest first)
        usort($files, function($a, $b) {
            return filemtime($a) - filemtime($b);
        });

        $count = count($files) - 7;
        for ($i = 0; $i < $count; $i++) {
            unlink($files[$i]);
            $this->info("???? Deleted old backup: " . basename($files[$i]));
        }
    }

    private function sendNotification($filename, $size)
    {
        try {
            // Generate secure download link (reusing the logic from DB backup)
            $token = hash_hmac('sha256', $filename, config('app.key'));
            $downloadUrl = route('system.backups.download', ['filename' => $filename, 'token' => $token]);
            $recipient = env('BACKUP_NOTIFICATION_EMAIL', 'csenerds@gmail.com');
            $date = Carbon::now()->toDateTimeString();
            $formattedSize = $this->formatBytes($size);

            Mail::to($recipient)->send(
                new BackupNotificationMail('Source Code', $filename, $formattedSize, $date, $downloadUrl)
            );

            $this->info('???? Notification sent to ' . $recipient);
        } catch (\Exception $e) {
            Log::error("Code backup notification failed: " . $e->getMessage());
            $this->warn('??????  Could not send notification: ' . $e->getMessage());
        }
    }

    private function formatBytes($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
}

