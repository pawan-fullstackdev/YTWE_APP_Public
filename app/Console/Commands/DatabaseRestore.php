<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseRestore extends Command
{
    protected $signature = 'db:restore {file : The backup file to restore}';
    protected $description = 'Restore database from a backup file';

    public function handle()
    {
        $file = $this->argument('file');
        $backupPath = storage_path('app/backups/' . $file);

        if (!file_exists($backupPath)) {
            $this->error("❌ Backup file not found: {$file}");
            $this->listAvailableBackups();
            return Command::FAILURE;
        }

        // Confirm restoration
        if (!$this->confirm('⚠️  This will REPLACE your current database. Are you sure?')) {
            $this->info('Restoration cancelled.');
            return Command::SUCCESS;
        }

        $this->warn('🔄 Starting database restoration...');

        try {
            // Get database configuration
            $database = env('DB_DATABASE');
            $username = env('DB_USERNAME');
            $password = env('DB_PASSWORD');
            $host = env('DB_HOST');

            // Create mysql restore command
            $command = sprintf(
                'mysql --user=%s --password=%s --host=%s %s < %s',
                escapeshellarg($username),
                escapeshellarg($password),
                escapeshellarg($host),
                escapeshellarg($database),
                escapeshellarg($backupPath)
            );

            // Execute restore
            exec($command, $output, $returnCode);

            if ($returnCode === 0) {
                $this->info('✅ Database restored successfully!');
                return Command::SUCCESS;
            } else {
                $this->error('❌ Restoration failed!');
                return Command::FAILURE;
            }
        } catch (\Exception $e) {
            $this->error('❌ Restoration error: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }

    private function listAvailableBackups()
    {
        $backupPath = storage_path('app/backups');
        $files = glob($backupPath . '/backup-*.sql');

        if (empty($files)) {
            $this->warn('No backups found.');
            return;
        }

        $this->info("\nAvailable backups:");
        foreach ($files as $file) {
            $filename = basename($file);
            $size = filesize($file);
            $date = date('Y-m-d H:i:s', filemtime($file));
            $this->line("  - {$filename} ({$this->formatBytes($size)}) - {$date}");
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
