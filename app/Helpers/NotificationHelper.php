<?php

namespace App\Helpers;

use App\Models\Notification;

class NotificationHelper
{
    public static function send($userId, $actorId, $type, $target = null): void
    {
        if ($userId == $actorId) return;

        Notification::create([
            'user_id'     => $userId,
            'actor_id'    => $actorId,
            'type'        => $type,
            'target_id'   => $target?->id,
            'target_type' => $target ? get_class($target) : null,
            'is_read'     => false,
        ]);
    }
}