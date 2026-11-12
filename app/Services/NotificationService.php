<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    /**
     * Create an in-app notification for a specific user.
     */
    public function notifyUser(
        int $userId,
        string $title,
        string $message,
        ?int $shipmentId = null
    ): Notification {
        return Notification::create([
            'user_id' => $userId,
            'shipment_id' => $shipmentId,
            'title' => $title,
            'message' => $message,
        ]);
    }
}
