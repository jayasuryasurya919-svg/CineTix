<?php

namespace App\Actions;

use App\Models\Admin;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class SendNotificationAction
{
    /**
     * Send notification to a single user.
     */
    public function toUser(User $user, string $title, string $message, ?string $url = null, string $type = 'info'): void
    {
        try {
            $user->notify(new SystemNotification($title, $message, $url, $type));
            
            Log::info('Notification sent to user', [
                'user_id' => $user->id,
                'title' => $title,
                'type' => $type,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to send notification to user', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Send notification to a single admin.
     */
    public function toAdmin(Admin $admin, string $title, string $message, ?string $url = null, string $type = 'info'): void
    {
        try {
            $admin->notify(new SystemNotification($title, $message, $url, $type));
            
            Log::info('Notification sent to admin', [
                'admin_id' => $admin->id,
                'title' => $title,
                'type' => $type,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to send notification to admin', [
                'admin_id' => $admin->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Send notification to multiple users.
     */
    public function toUsers(Collection|array $users, string $title, string $message, ?string $url = null, string $type = 'info'): int
    {
        $users = collect($users);
        $sent = 0;
        $failed = 0;

        $users->each(function (User $user) use ($title, $message, $url, $type, &$sent, &$failed) {
            try {
                $user->notify(new SystemNotification($title, $message, $url, $type));
                $sent++;
            } catch (\Throwable $e) {
                $failed++;
                Log::warning('Failed to send notification to user', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                ]);
            }
        });

        Log::info('Bulk notification sent to users', [
            'total' => $users->count(),
            'sent' => $sent,
            'failed' => $failed,
            'title' => $title,
        ]);

        return $sent;
    }

    /**
     * Send notification to all active users.
     */
    public function toAllUsers(string $title, string $message, ?string $url = null, string $type = 'info', int $chunkSize = 100): int
    {
        $sent = 0;

        User::chunk($chunkSize, function ($users) use ($title, $message, $url, $type, &$sent) {
            /** @var User $user */
            foreach ($users as $user) {
                try {
                    $user->notify(new SystemNotification($title, $message, $url, $type));
                    $sent++;
                } catch (\Throwable $e) {
                    Log::warning('Failed to send notification', [
                        'user_id' => $user->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        });

        Log::info('Notification broadcast to all users', [
            'sent' => $sent,
            'title' => $title,
        ]);

        return $sent;
    }

    /**
     * Send notification to all admins.
     */
    public function toAllAdmins(string $title, string $message, ?string $url = null, string $type = 'info'): int
    {
        $admins = Admin::all();
        $sent = 0;

        $admins->each(function (Admin $admin) use ($title, $message, $url, $type, &$sent) {
            try {
                $admin->notify(new SystemNotification($title, $message, $url, $type));
                $sent++;
            } catch (\Throwable $e) {
                Log::warning('Failed to send notification to admin', [
                    'admin_id' => $admin->id,
                    'error' => $e->getMessage(),
                ]);
            }
        });

        Log::info('Notification sent to all admins', [
            'sent' => $sent,
            'title' => $title,
        ]);

        return $sent;
    }

    /**
     * Send notification to users by role.
     */
    public function toUsersByRole(string $role, string $title, string $message, ?string $url = null, string $type = 'info'): int
    {
        $users = User::where('role', $role)->get();
        return $this->toUsers($users, $title, $message, $url, $type);
    }
}

