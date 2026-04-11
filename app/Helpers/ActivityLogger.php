<?php

namespace App\Helpers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    /**
     * Log an activity
     *
     * @param string $action Action identifier (e.g., 'user.created')
     * @param string $description Human-readable description
     * @param string|null $modelType Model class name
     * @param mixed|null $modelId Model ID
     * @param array|null $oldValues Old values before change
     * @param array|null $newValues New values after change
     * @param \App\Models\User|null $user Custom user (defaults to authenticated user)
     * @return ActivityLog
     */
    public static function log(
        string $action,
        string $description,
        ?string $modelType = null,
        $modelId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        $user = null
    ): ActivityLog {
        $user = $user ?? Auth::user();

        return ActivityLog::create([
            'user_id' => $user?->id,
            'user_email' => $user?->email ?? 'system',
            'user_name' => $user?->name ?? 'System',
            'user_role' => $user?->role ?? 'system',
            'action' => $action,
            'description' => $description,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'old_values' => $oldValues ? self::sanitize($oldValues) : null,
            'new_values' => $newValues ? self::sanitize($newValues) : null,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'url' => Request::fullUrl(),
            'method' => Request::method(),
        ]);
    }

    /**
     * Log activity with a specific user
     */
    public static function logAs($user, string $action, string $description, ?string $modelType = null, $modelId = null, ?array $oldValues = null, ?array $newValues = null): ActivityLog
    {
        return self::log($action, $description, $modelType, $modelId, $oldValues, $newValues, $user);
    }

    /**
     * Log system action (no user)
     */
    public static function logSystem(string $action, string $description, ?string $modelType = null, $modelId = null): ActivityLog
    {
        return ActivityLog::create([
            'user_id' => null,
            'user_email' => 'system',
            'user_name' => 'System',
            'user_role' => 'system',
            'action' => $action,
            'description' => $description,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'old_values' => null,
            'new_values' => null,
            'ip_address' => Request::ip(),
            'user_agent' => 'System',
            'url' => Request::fullUrl(),
            'method' => Request::method(),
        ]);
    }

    /**
     * Sanitize sensitive data from values
     */
    private static function sanitize(array $values): array
    {
        $sensitiveKeys = ['password', 'password_confirmation', 'token', 'api_key', 'secret'];
        
        foreach ($sensitiveKeys as $key) {
            if (isset($values[$key])) {
                $values[$key] = '[REDACTED]';
            }
        }
        
        return $values;
    }

    /**
     * Get action categories for filtering
     */
    public static function getActionCategories(): array
    {
        return [
            'Authentication' => [
                'auth.login.success',
                'auth.login.failed',
                'auth.logout',
                'auth.password.changed',
            ],
            'User Management' => [
                'user.created',
                'user.updated',
                'user.deleted',
                'user.role.changed',
                'user.email.verified',
                'user.imported',
            ],
            'Plans' => [
                'plan.created',
                'plan.updated',
                'plan.deleted',
            ],
            'Subscriptions' => [
                'subscription.created',
                'subscription.updated',
                'subscription.cancelled',
                'subscription.renewed',
                'subscription.deleted',
                'subscription.expired',
            ],
            'Payments' => [
                'payment.order.created',
                'payment.success',
                'payment.failed',
                'payment.refunded',
            ],
            'Meetings' => [
                'meeting.created',
                'meeting.updated',
                'meeting.deleted',
                'meeting.bulk_deleted',
            ],
            'Database' => [
                'backup.created',
                'backup.restored',
                'backup.deleted',
            ],
            'System' => [
                'system.cache.cleared',
                'system.settings.updated',
            ],
        ];
    }
}
