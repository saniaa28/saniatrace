<?php

namespace App\Policies;

use App\Models\ShipmentException;
use App\Models\User;

class ShipmentExceptionPolicy
{
    /**
     * Determine whether the user can view the shipment exception.
     */
    public function view(User $user, ShipmentException $exception): bool
    {
        if ($user->isAdmin() || $user->isOperator()) {
            return true;
        }

        return $user->isCustomer() && (int) $exception->shipment?->customer_id === (int) $user->id;
    }

    /**
     * Determine whether the user can create shipment exceptions.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isOperator();
    }

    /**
     * Determine whether the user can update the shipment exception.
     */
    public function update(User $user, ShipmentException $exception): bool
    {
        return $user->isAdmin() || $user->isOperator();
    }
}
