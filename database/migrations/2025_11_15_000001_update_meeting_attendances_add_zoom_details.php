<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('meeting_attendances', 'zoom_email')) {
            Schema::table('meeting_attendances', function (Blueprint $table) {
                $table->string('zoom_email')->nullable()->after('user_id');
                $table->string('zoom_name')->nullable()->after('zoom_email');
                $table->string('zoom_participant_id')->nullable()->after('zoom_name');
                $table->string('zoom_user_id')->nullable()->after('zoom_participant_id');
                $table->string('zoom_registrant_id')->nullable()->after('zoom_user_id');
            });
        }

        if (Schema::hasColumn('meeting_attendances', 'user_id')) {
            DB::statement('ALTER TABLE meeting_attendances MODIFY user_id BIGINT UNSIGNED NULL');
        }

        Schema::table('meeting_attendances', function (Blueprint $table) {
            if (Schema::hasColumn('meeting_attendances', 'zoom_email')) {
                $table->unique(['zoom_meeting_id', 'zoom_email'], 'meeting_attendances_meeting_email_unique');
            }

            if (Schema::hasColumn('meeting_attendances', 'zoom_participant_id')) {
                $table->unique(['zoom_meeting_id', 'zoom_participant_id'], 'meeting_attendances_meeting_participant_unique');
            }

            if (Schema::hasColumn('meeting_attendances', 'zoom_registrant_id')) {
                $table->unique(['zoom_meeting_id', 'zoom_registrant_id'], 'meeting_attendances_meeting_registrant_unique');
            }
        });
    }

    public function down(): void
    {
        Schema::table('meeting_attendances', function (Blueprint $table) {
            if (Schema::hasColumn('meeting_attendances', 'zoom_email')) {
                $table->dropUnique('meeting_attendances_meeting_email_unique');
            }

            if (Schema::hasColumn('meeting_attendances', 'zoom_participant_id')) {
                $table->dropUnique('meeting_attendances_meeting_participant_unique');
            }

            if (Schema::hasColumn('meeting_attendances', 'zoom_registrant_id')) {
                $table->dropUnique('meeting_attendances_meeting_registrant_unique');
            }
        });

        if (Schema::hasColumn('meeting_attendances', 'zoom_email')) {
            Schema::table('meeting_attendances', function (Blueprint $table) {
                $table->dropColumn(['zoom_email', 'zoom_name', 'zoom_participant_id', 'zoom_user_id', 'zoom_registrant_id']);
            });
        }

        if (Schema::hasColumn('meeting_attendances', 'user_id')) {
            DB::statement('ALTER TABLE meeting_attendances MODIFY user_id BIGINT UNSIGNED NOT NULL');
        }
    }
};
