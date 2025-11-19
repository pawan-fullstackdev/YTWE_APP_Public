<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('zoom_meeting_registrants', function (Blueprint $table) {
            // Add user_id to link registrants to users (nullable for manual emails)
            if (!Schema::hasColumn('zoom_meeting_registrants', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->onDelete('cascade');
            }
            
            // Add zoom_meeting_id foreign key
            if (!Schema::hasColumn('zoom_meeting_registrants', 'zoom_meeting_id')) {
                $table->foreignId('zoom_meeting_id')->nullable()->after('user_id')->constrained('zoom_meetings')->onDelete('cascade');
            }
            
            // Track invitation and reminder emails
            if (!Schema::hasColumn('zoom_meeting_registrants', 'invitation_sent_at')) {
                $table->timestamp('invitation_sent_at')->nullable()->after('is_recurring_exempt');
            }
            if (!Schema::hasColumn('zoom_meeting_registrants', 'reminder_sent_at')) {
                $table->timestamp('reminder_sent_at')->nullable()->after('invitation_sent_at');
            }
            
            // Store personalized join URL from Zoom
            if (!Schema::hasColumn('zoom_meeting_registrants', 'personalized_join_url')) {
                $table->text('personalized_join_url')->nullable()->after('join_url');
            }
            
            // Add indexes (check if they don't exist)
            if (!$this->indexExists('zoom_meeting_registrants', 'zoom_meeting_registrants_user_id_index')) {
                $table->index('user_id');
            }
            if (!$this->indexExists('zoom_meeting_registrants', 'zoom_meeting_registrants_zoom_meeting_id_index')) {
                $table->index('zoom_meeting_id');
            }
            if (!$this->indexExists('zoom_meeting_registrants', 'zoom_meeting_registrants_email_status_index')) {
                $table->index(['email', 'status']);
            }
        });
    }
    
    private function indexExists($table, $index)
    {
        $connection = Schema::getConnection();
        $indexes = $connection->getDoctrineSchemaManager()->listTableIndexes($table);
        return array_key_exists($index, $indexes);
    }

    public function down(): void
    {
        Schema::table('zoom_meeting_registrants', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['zoom_meeting_id']);
            $table->dropIndex(['email', 'status']);
            $table->dropForeign(['user_id']);
            $table->dropForeign(['zoom_meeting_id']);
            $table->dropColumn([
                'user_id',
                'zoom_meeting_id',
                'invitation_sent_at',
                'reminder_sent_at',
                'personalized_join_url'
            ]);
        });
    }
};
