<?php

use App\Models\ZoomMeeting;
use Carbon\Carbon;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Test a meeting from the database
$meeting = ZoomMeeting::orderBy('id', 'desc')->first();

if (!$meeting) {
    echo "No meeting found to test.\n";
    exit;
}

echo "App Timezone: " . config('app.timezone') . "\n";
echo "Database start_time (raw): " . $meeting->getAttributes()['start_time'] . "\n";
echo "Model start_time (accessed): " . $meeting->start_time->toDateTimeString() . " (" . $meeting->start_time->getTimezone()->getName() . ")\n";

// Let's see what happens without my manually added accessor
// I'll check a field that DOESN'T have an accessor yet, like created_at
echo "Model created_at (raw): " . $meeting->getAttributes()['created_at'] . "\n";
$created_at = $meeting->created_at;
echo "Model created_at (accessed): " . $created_at->toDateTimeString() . " (" . $created_at->getTimezone()->getName() . ")\n";

if ($created_at->toDateTimeString() === $meeting->getAttributes()['created_at']) {
    echo "❌ WARNING: Laravel is treating UTC storage as IST directly. Time is 5.5 hours behind.\n";
} else {
    echo "✅ Laravel is correctly shifting the time.\n";
}
