<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BackfillSessionDeductions extends Command
{
    protected $signature = 'sessions:backfill {--days=10 : Number of days to look back} {--dry-run : Preview without making changes}';
    protected $description = 'Backfill session deductions for portal user attendance';

    public function handle()
    {
        $days = (int) $this->option('days');
        $dryRun = $this->option('dry-run');
        $cutoffDate = Carbon::now()->subDays($days);

        $this->info("=== SESSION DEDUCTION BACKFILL (Last {$days} Days) ===");
        $this->newLine();

        if ($dryRun) {
            $this->warn("DRY RUN MODE - No changes will be made");
            $this->newLine();
        }

        // Get portal user attendances - simpler query
        $attendances = DB::table('meeting_attendances as ma')
            ->join('users as u', 'ma.user_id', '=', 'u.id')
            ->join('zoom_meetings as zm', 'ma.zoom_meeting_id', '=', 'zm.id')
            ->where('ma.created_at', '>=', $cutoffDate)
            ->whereNotNull('ma.user_id')
            ->select([
                'ma.id as attendance_id',
                'ma.user_id',
                'u.name',
                'u.email',
                'zm.topic as meeting_topic',
                'ma.created_at as attendance_date'
            ])
            ->orderBy('ma.created_at', 'desc')
            ->get();

        $this->info("Total portal user attendances: " . $attendances->count());

        // Filter out those already with deductions
        $missingDeductions = $attendances->filter(function($att) {
            $exists = DB::table('subscription_redemptions')
                ->where('user_id', $att->user_id)
                ->where('source', 'zoom_attendance')
                ->where('notes', 'LIKE', '%attendance_id:' . $att->attendance_id . '%')
                ->exists();
            return !$exists;
        });

        $this->info("Missing session deductions: " . $missingDeductions->count());
        $this->newLine();

        if ($missingDeductions->isEmpty()) {
            $this->info("All sessions already deducted!");
            return 0;
        }

        $processed = 0;
        $skipped = 0;
        $errors = [];

        foreach ($missingDeductions as $missing) {
            $this->line("Processing: {$missing->name} - {$missing->meeting_topic}");
            
            if ($dryRun) {
                $this->line("  [DRY RUN] Would deduct 1 session");
                $processed++;
                continue;
            }

            try {
                $subscription = DB::table('subscriptions')
                    ->where('user_id', $missing->user_id)
                    ->where('status', 'active')
                    ->where('sessions_remaining', '>', 0)
                    ->first();

                if (!$subscription) {
                    $this->warn("  Skipped - No active subscription");
                    $skipped++;
                    continue;
                }

                DB::beginTransaction();

                DB::table('subscription_redemptions')->insert([
                    'subscription_id' => $subscription->id,
                    'user_id' => $missing->user_id,
                    'source' => 'zoom_attendance',
                    'sessions_deducted' => 1,
                    'notes' => 'attendance_id:' . $missing->attendance_id . ' meeting:' . $missing->meeting_topic,
                    'created_at' => $missing->attendance_date,
                    'updated_at' => Carbon::now(),
                ]);

                DB::table('subscriptions')
                    ->where('id', $subscription->id)
                    ->decrement('sessions_remaining', 1);

                DB::commit();

                $this->info("  Deducted 1 session");
                $processed++;

            } catch (\Exception $e) {
                DB::rollBack();
                $this->error("  Error: " . $e->getMessage());
                $errors[] = $e->getMessage();
            }
        }

        $this->newLine();
        $this->info("======================================================================");
        $this->info("SUMMARY: Processed: {$processed} | Skipped: {$skipped} | Errors: " . count($errors));
        $this->newLine();
        $this->info($dryRun ? "Dry run complete!" : "Backfill complete!");

        return 0;
    }
}
