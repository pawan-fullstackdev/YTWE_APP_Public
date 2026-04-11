<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\BackupNotificationMail;
use Carbon\Carbon;

class DatabaseBackup extends Command
{
    protected $signature = 'db:backup {--notify : Send email notification}';
    protected $description = 'Create a database backup';

    public function handle()
    {
        $this->info('Starting database backup...');

        try {
            $filename = 'backup-' . Carbon::now()->format('Y-m-d_H-i-s') . '.sql';
            $path = storage_path('app/backups/' . $filename);

            // Create backups directory if it doesn't exist
            if (!file_exists(storage_path('app/backups'))) {
                mkdir(storage_path('app/backups'), 0755, true);
            }

            // Get database configuration
            $database = env('DB_DATABASE');
            $username = env('DB_USERNAME');
            $password = env('DB_PASSWORD');
            $host = env('DB_HOST');

            // Find mysqldump path (Laragon uses specific path)
            $mysqldump = 'C:\\laragon\\bin\\mysql\\mysql-8.0.30-winx64\\bin\\mysqldump.exe';
            
            // Fallback to system mysqldump if Laragon path doesn't exist
            if (!file_exists($mysqldump)) {
                $mysqldump = 'mysqldump';
            }

            // Create mysqldump command with proper escaping for Windows
            $command = sprintf(
                '"%s" --user=%s --password=%s --host=%s %s > "%s" 2>&1',
                $mysqldump,
                $username,
                $password,
                $host,
                $database,
                $path
            );

            // Verify shell execution is available
            if (!function_exists('exec')) {
                $this->error('??? Critical: The PHP "exec" function is disabled on this server.');
                $this->info('To fix this, either:');
                $this->info('1. Enable "exec" in your hosting panel (PHP Settings).');
                $this->info('2. Set up a manual Cron Job in Hostinger:');
                $this->info('   Command: /usr/bin/mysqldump -u ' . $username . ' -p\'' . $password . '\' ' . $database . ' > ' . $path);
                
                Log::error('Database Backup failed: exec() function is disabled.');
                return Command::FAILURE;
            }

            // Execute backup
            exec($command, $output, $returnCode);

            if ($returnCode === 0 && file_exists($path)) {
                $size = filesize($path);
                $this->info("??? Backup created successfully: {$filename}");
                $this->info("???? Size: " . $this->formatBytes($size));

                // Clean old backups (keep last 30 days)
                $this->cleanOldBackups();

                // Send notification if requested
                if ($this->option('notify')) {
                    $this->sendNotification($filename, $size);
                }

                return Command::SUCCESS;
            } else {
                $this->error('??? Backup failed!');
                return Command::FAILURE;
            }
        } catch (\Exception $e) {
            $this->error('??? Backup error: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }

    private function cleanOldBackups()
    {
        $backupPath = storage_path('app/backups');
        $files = glob($backupPath . '/backup-*.sql');
        $cutoffDate = Carbon::now()->subDays(30);

        $deleted = 0;
        foreach ($files as $file) {
            if (filemtime($file) < $cutoffDate->timestamp) {
                unlink($file);
                $deleted++;
            }
        }

        if ($deleted > 0) {
            $this->info("???? Cleaned {$deleted} old backup(s)");
        }
    }

    private function sendNotification($filename, $size)
    {
        try {
            // Generate secure download link
            $token = hash_hmac('sha256', $filename, config('app.key'));
            $downloadUrl = route('system.backups.download', ['filename' => $filename, 'token' => $token]);
            $recipient = env('BACKUP_NOTIFICATION_EMAIL', 'csenerds@gmail.com');
            $date = Carbon::now()->toDateTimeString();
            $formattedSize = $this->formatBytes($size);

            Mail::to($recipient)->send(
                new BackupNotificationMail('Database', $filename, $formattedSize, $date, $downloadUrl)
            );

            $this->info('???? Notification sent');
        } catch (\Exception $e) {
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

