<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class AuditService
{
    /**
     * Log an action to the audit log.
     *
     * @param string $action
     * @param string $entityType
     * @param int|null $entityId
     * @param array|null $oldValues
     * @param array|null $newValues
     * @param string|null $description
     * @return AuditLog|null
     */
    public static function log(
        string $action,
        string $entityType,
        ?int $entityId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $description = null
    ): ?AuditLog {
        $user = auth()->user() ?? auth('admin')->user();
        
        if (!$user) {
            return null;
        }

        return AuditLog::create([
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'user_id' => $user->id,
            'user_type' => auth('admin')->check() ? 'admin' : 'user',
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'description' => $description,
        ]);
    }

    /**
     * Log a create action.
     *
     * @param object $entity
     * @param string|null $description
     * @return AuditLog|null
     */
    public static function logCreate(object $entity, ?string $description = null): ?AuditLog
    {
        return self::log(
            'create',
            class_basename($entity),
            $entity->id,
            null,
            $entity->toArray(),
            $description ?? "Created new " . class_basename($entity)
        );
    }

    /**
     * Log an update action.
     *
     * @param object $entity
     * @param array $oldValues
     * @param string|null $description
     * @return AuditLog|null
     */
    public static function logUpdate(object $entity, array $oldValues, ?string $description = null): ?AuditLog
    {
        return self::log(
            'update',
            class_basename($entity),
            $entity->id,
            $oldValues,
            $entity->toArray(),
            $description ?? "Updated " . class_basename($entity)
        );
    }

    /**
     * Log a delete action.
     *
     * @param object $entity
     * @param string|null $description
     * @return AuditLog|null
     */
    public static function logDelete(object $entity, ?string $description = null): ?AuditLog
    {
        return self::log(
            'delete',
            class_basename($entity),
            $entity->id,
            $entity->toArray(),
            null,
            $description ?? "Deleted " . class_basename($entity)
        );
    }

    /**
     * Log a login action.
     *
     * @param object $user
     * @param string $userType
     * @return AuditLog|null
     */
    public static function logLogin(object $user, string $userType = 'user'): ?AuditLog
    {
        return self::log(
            'login',
            class_basename($user),
            $user->id,
            null,
            null,
            "User logged in"
        );
    }

    /**
     * Log a logout action.
     *
     * @param object $user
     * @param string $userType
     * @return AuditLog|null
     */
    public static function logLogout(object $user, string $userType = 'user'): ?AuditLog
    {
        return self::log(
            'logout',
            class_basename($user),
            $user->id,
            null,
            null,
            "User logged out"
        );
    }

    /**
     * Log a booking action.
     *
     * @param object $pemesanan
     * @param string $action
     * @param string|null $description
     * @return AuditLog|null
     */
    public static function logBooking(object $pemesanan, string $action = 'create', ?string $description = null): ?AuditLog
    {
        return self::log(
            "booking_{$action}",
            'Pemesanan',
            $pemesanan->id,
            null,
            $pemesanan->toArray(),
            $description ?? "Booking {$action}"
        );
    }
}
