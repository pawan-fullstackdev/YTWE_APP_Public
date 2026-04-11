<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('zoom_meetings', function (Blueprint $table) {
            $table->string('invite_status')->default('pending')->after('status');
            // pending, processing, completed, partial, failed
            $table->integer('invite_retry_count')->default(0)->after('invite_status');
        });
        
        Schema::table('zoom_meeting_registrants', function (Blueprint $table) {
            $table->boolean('invitation_sent')->default(false)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('zoom_meetings', function (Blueprint $table) {
            $table->dropColumn(['invite_status', 'invite_retry_count']);
        });
        
        Schema::table('zoom_meeting_registrants', function (Blueprint $table) {
            $table->dropColumn('invitation_sent');
        });
    }
};
