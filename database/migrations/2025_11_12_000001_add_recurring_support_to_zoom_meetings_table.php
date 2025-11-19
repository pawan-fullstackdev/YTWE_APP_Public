<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('zoom_meetings', function (Blueprint $table) {
            // Meeting type: one-time or recurring
            $table->enum('meeting_type', ['one-time', 'recurring'])->default('one-time')->after('status');
            
            // Recurrence pattern stored as JSON
            // Example: {"type": "daily", "end_date": "2025-12-31", "occurrences": 30}
            $table->json('recurrence_pattern')->nullable()->after('meeting_type');
            
            // For recurring meeting instances
            $table->foreignId('parent_meeting_id')->nullable()->constrained('zoom_meetings')->onDelete('cascade')->after('recurrence_pattern');
            
            // Zoom occurrence ID for recurring meetings
            $table->string('occurrence_id')->nullable()->after('parent_meeting_id');
            
            // Add index for better performance
            $table->index(['meeting_type', 'start_time']);
            $table->index('parent_meeting_id');
        });
    }

    public function down(): void
    {
        Schema::table('zoom_meetings', function (Blueprint $table) {
            $table->dropIndex(['meeting_type', 'start_time']);
            $table->dropIndex(['parent_meeting_id']);
            $table->dropForeign(['parent_meeting_id']);
            $table->dropColumn([
                'meeting_type',
                'recurrence_pattern',
                'parent_meeting_id',
                'occurrence_id'
            ]);
        });
    }
};
