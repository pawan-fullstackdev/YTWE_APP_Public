<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class BackupController extends Controller
{
    private const RESTORE_PASSWORD = 'DIplo@6589@#$';

    public function index()
    {
        $backupPath = storage_path('app/backups');
        $backups = [];

        if (file_exists($backupPath)) {
            $files = glob($backupPath . '/backup-*.sql');
            
            foreach ($files as $file) {
                $backups[] = [
                    'filename' => basename($file),
                    'size' => filesize($file),
                    'size_formatted' => $this->formatBytes(filesize($file)),
                    'date' => Carbon::createFromTimestamp(filemtime($file)),
                    'path' => $file,
                ];
            }

            // Sort by date descending (newest first)
            usort($backups, function($a, $b) {
                return $b['date']->timestamp - $a['date']->timestamp;
            });
        }

        return view('admin.backups.index', compact('backups'));
    }

    public function create(Request $request)
    {
        try {
            // Run backup command
            Artisan::call('db:backup', ['--notify' => true]);
            $output = Artisan::output();

            \App\Helpers\ActivityLogger::log(
                'backup.created',
                'Created database backup manually',
                'Backup',
                null
            );

            return redirect()->route('admin.backups.index')
                ->with('success', 'Database backup created successfully! Email notification sent.');
        } catch (\Exception $e) {
            \App\Helpers\ActivityLogger::log(
                'backup.create.failed',
                'Failed to create backup: ' . $e->getMessage(),
                'Backup',
                null
            );

            return redirect()->route('admin.backups.index')
                ->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    public function download($filename)
    {
        $path = storage_path('app/backups/' . $filename);

        if (!file_exists($path)) {
            return redirect()->route('admin.backups.index')
                ->with('error', 'Backup file not found.');
        }

        return response()->download($path);
    }

    public function restore(Request $request)
    {
        $request->validate([
            'filename' => 'required|string',
            'password' => 'required|string',
        ]);

        $filename = $request->filename;

        // Verify password
        if ($request->password !== self::RESTORE_PASSWORD) {
            \App\Helpers\ActivityLogger::log(
                'backup.restore.failed',
                'Failed to restore backup (invalid password): ' . $filename,
                null,
                null,
                null,
                null,
                auth()->user()
            );

            return redirect()->route('admin.backups.index')
                ->with('error', 'Invalid restore password. Restoration cancelled for security.');
        }

        $path = storage_path('app/backups/' . $filename);

        if (!file_exists($path)) {
            return redirect()->route('admin.backups.index')
                ->with('error', 'Backup file not found.');
        }

        // Log the attempt
        \App\Helpers\ActivityLogger::log(
            'backup.restore.started',
            'Started restoring database backup: ' . $filename,
            'Backup',
            $filename
        );

        try {
            // Get database configuration
            $database = env('DB_DATABASE');
            $username = env('DB_USERNAME');
            $password = env('DB_PASSWORD');
            $host = env('DB_HOST');

            // Find mysql path (Laragon)
            $mysql = 'C:\\laragon\\bin\\mysql\\mysql-8.0.30-winx64\\bin\\mysql.exe';
            if (!file_exists($mysql)) {
                $mysql = 'mysql';
            }

            // Create command
            $command = sprintf(
                '"%s" --user=%s --password=%s --host=%s %s < "%s" 2>&1',
                $mysql,
                $username,
                $password,
                $host,
                $database,
                $path
            );

            // Execute
            $output = [];
            $returnVar = null;
            exec($command, $output, $returnVar);

            if ($returnVar === 0) {
                \App\Helpers\ActivityLogger::log(
                    'backup.restored',
                    'Successfully restored database backup: ' . $filename,
                    'Backup',
                    $filename
                );

                return redirect()->route('admin.backups.index')
                    ->with('success', 'Database restored successfully from ' . $filename);
            } else {
                \App\Helpers\ActivityLogger::log(
                    'backup.restore.error',
                    'Error restoring backup: ' . implode("\n", $output),
                    'Backup',
                    $filename
                );

                return redirect()->route('admin.backups.index')
                    ->with('error', 'Failed to restore database. Error: ' . implode("\n", $output));
            }
        } catch (\Exception $e) {
            \App\Helpers\ActivityLogger::log(
                'backup.restore.error',
                'Exception restoring backup: ' . $e->getMessage(),
                'Backup',
                $filename
            );

            return redirect()->route('admin.backups.index')
                ->with('error', 'Restoration error: ' . $e->getMessage());
        }
    }

    public function delete(Request $request, $filename)
    {
        $request->validate([
            'delete_password' => 'required|string',
        ]);

        // Verify password
        if ($request->delete_password !== self::RESTORE_PASSWORD) {
            \App\Helpers\ActivityLogger::log(
                'backup.delete.failed',
                'Failed to delete backup (invalid password): ' . $filename,
                null,
                null,
                null,
                null,
                auth()->user()
            );

            return redirect()->route('admin.backups.index')
                ->with('error', 'Invalid delete password. Deletion cancelled for security.');
        }

        $path = storage_path('app/backups/' . $filename);

        if (!file_exists($path)) {
            return redirect()->route('admin.backups.index')
                ->with('error', 'Backup file not found.');
        }

        try {
            unlink($path);

            \App\Helpers\ActivityLogger::log(
                'backup.deleted',
                'Deleted database backup: ' . $filename,
                'Backup',
                $filename
            );

            return redirect()->route('admin.backups.index')
                ->with('success', 'Backup deleted successfully: ' . $filename);
        } catch (\Exception $e) {
            \App\Helpers\ActivityLogger::log(
                'backup.delete.error',
                'Error deleting backup: ' . $e->getMessage(),
                'Backup',
                $filename
            );

            return redirect()->route('admin.backups.index')
                ->with('error', 'Failed to delete backup: ' . $e->getMessage());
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
