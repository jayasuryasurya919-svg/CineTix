<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class AuditLogService
{
    public static function log(
        $user,
        string $action,
        $entity = null,
        array $oldValues = null,
        array $newValues = null,
        string $description = null
    ): AuditLog {
        return AuditLog::create([
            'user_type' => $user ? get_class($user) : null,
            'user_id' => $user?->id,
            'action' => $action,
            'entity_type' => $entity ? get_class($entity) : null,
            'entity_id' => $entity?->id,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'description' => $description,
        ]);
    }

    public static function logCreate($user, $entity, array $newValues = null, string $description = null): AuditLog
    {
        return self::log($user, 'create', $entity, null, $newValues, $description);
    }

    public static function logUpdate($user, $entity, array $oldValues, array $newValues, string $description = null): AuditLog
    {
        return self::log($user, 'update', $entity, $oldValues, $newValues, $description);
    }

    public static function logDelete($user, $entity, array $oldValues = null, string $description = null): AuditLog
    {
        return self::log($user, 'delete', $entity, $oldValues, null, $description);
    }

    public static function logLogin($user, string $description = 'User logged in'): AuditLog
    {
        return self::log($user, 'login', null, null, null, $description);
    }

    public static function logLogout($user, string $description = 'User logged out'): AuditLog
    {
        return self::log($user, 'logout', null, null, null, $description);
    }

    public static function logExport($user, string $entityType, string $description = null): AuditLog
    {
        return self::log($user, 'export', null, null, null, $description ?? "Exported {$entityType}");
    }
}
