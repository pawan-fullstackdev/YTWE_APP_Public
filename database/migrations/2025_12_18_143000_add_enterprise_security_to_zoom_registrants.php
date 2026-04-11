<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds enterprise security tracking fields to zoom_meeting_registrants
     */
    public function up(): void
    {
        Schema::table('zoom_meeting_registrants', function (Blueprint $table) {
            // Secure join token (signed URL token)
            if (!Schema::hasColumn('zoom_meeting_registrants', 'join_token')) {
                $table->string('join_token', 512)->nullable()->unique()->after('personalized_join_url');
            }
            
            // Track if user has already joined (prevents replay attacks)
            if (!Schema::hasColumn('zoom_meeting_registrants', 'joined_at')) {
                $table->timestamp('joined_at')->nullable()->after('join_token');
            }
            
            // Device fingerprint for security validation
            if (!Schema::hasColumn('zoom_meeting_registrants', 'device_hash')) {
                $table->string('device_hash', 64)->nullable()->after('joined_at');
            }
            
            // IP address of joining user
            if (!Schema::hasColumn('zoom_meeting_registrants', 'ip_address')) {
                $table->string('ip_address', 45)->nullable()->after('device_hash');
            }
            
            // Token expiration time
            if (!Schema::hasColumn('zoom_meeting_registrants', 'token_expires_at')) {
                $table->timestamp('token_expires_at')->nullable()->after('ip_address');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('zoom_meeting_registrants', function (Blueprint $table) {
            $columns = ['join_token', 'joined_at', 'device_hash', 'ip_address', 'token_expires_at'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('zoom_meeting_registrants', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
