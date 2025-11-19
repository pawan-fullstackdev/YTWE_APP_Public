<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            if (!Schema::hasColumn('subscriptions', 'sessions_used')) {
                $table->unsignedInteger('sessions_used')->default(0)->after('remaining_sessions');
            }

            if (!Schema::hasColumn('subscriptions', 'activates_at')) {
                $table->dateTime('activates_at')->nullable()->after('valid_until');
            }

            if (!Schema::hasColumn('subscriptions', 'activated_at')) {
                $table->dateTime('activated_at')->nullable()->after('activates_at');
            }

            if (!Schema::hasColumn('subscriptions', 'ended_at')) {
                $table->dateTime('ended_at')->nullable()->after('activated_at');
            }

            if (!Schema::hasColumn('subscriptions', 'upgraded_from_id')) {
                $table->foreignId('upgraded_from_id')
                    ->nullable()
                    ->after('plan_id')
                    ->constrained('subscriptions')
                    ->nullOnDelete();
            }
        });

        DB::statement("ALTER TABLE subscriptions MODIFY COLUMN status ENUM('upcoming','active','expired','cancelled','upgraded') DEFAULT 'upcoming'");

        DB::table('subscriptions')->whereNull('activates_at')->update(['activates_at' => DB::raw('created_at')]);
        DB::table('subscriptions')->whereNull('activated_at')->where('status', 'active')->update(['activated_at' => DB::raw('created_at')]);
        DB::table('subscriptions')->whereNull('ended_at')->where('status', 'expired')->update(['ended_at' => DB::raw('valid_until')]);

        $duplicateUserIds = DB::table('subscriptions')
            ->select('user_id')
            ->where('status', 'active')
            ->groupBy('user_id')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('user_id');

        foreach ($duplicateUserIds as $userId) {
            $activeIds = DB::table('subscriptions')
                ->where('user_id', $userId)
                ->where('status', 'active')
                ->orderByDesc('activated_at')
                ->orderByDesc('created_at')
                ->pluck('id');

            $keepId = $activeIds->shift();

            if (!empty($keepId) && $activeIds->isNotEmpty()) {
                DB::table('subscriptions')
                    ->whereIn('id', $activeIds)
                    ->update([
                        'status' => 'expired',
                        'ended_at' => DB::raw('COALESCE(ended_at, NOW())'),
                    ]);
            }
        }

        Schema::create('subscription_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subscription_id')->nullable()->constrained('subscriptions')->nullOnDelete();
            $table->foreignId('plan_id')->constrained('plans')->cascadeOnDelete();
            $table->string('event_type');
            $table->unsignedInteger('sessions')->default(0);
            $table->unsignedInteger('sessions_used')->default(0);
            $table->dateTime('purchased_at');
            $table->dateTime('activated_at')->nullable();
            $table->dateTime('expires_at')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        Schema::create('subscription_redemptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_id')->constrained('subscriptions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('sessions_used')->default(1);
            $table->dateTime('redeemed_at');
            $table->string('source')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_redemptions');
        Schema::dropIfExists('subscription_histories');

        Schema::table('subscriptions', function (Blueprint $table) {
            if (Schema::hasColumn('subscriptions', 'upgraded_from_id')) {
                $table->dropForeign(['upgraded_from_id']);
                $table->dropColumn('upgraded_from_id');
            }

            if (Schema::hasColumn('subscriptions', 'ended_at')) {
                $table->dropColumn('ended_at');
            }

            if (Schema::hasColumn('subscriptions', 'activated_at')) {
                $table->dropColumn('activated_at');
            }

            if (Schema::hasColumn('subscriptions', 'activates_at')) {
                $table->dropColumn('activates_at');
            }

            if (Schema::hasColumn('subscriptions', 'sessions_used')) {
                $table->dropColumn('sessions_used');
            }
        });

        DB::statement("ALTER TABLE subscriptions MODIFY COLUMN status ENUM('active','expired') DEFAULT 'active'");
    }
};
