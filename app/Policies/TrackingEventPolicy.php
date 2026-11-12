<?php

namespace App\Policies;

use App\Models\TrackingEvent;
use App\Models\User;

class TrackingEventPolicy
{
    /**
     * Determine whether the user can view the tracking event.
     */
    public function view(User $user, TrackingEvent $trackingEvent): bool
    {
        if ($user->isAdmin() || $user->isOperator()) {
            return true;
        }

        return $user->isCustomer() && (int) $trackingEvent->shipment?->customer_id === (int) $user->id;
    }

    /**
     * Determine whether the user can create tracking events.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isOperator();
    }
}
