<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Delivery;
use Illuminate\Auth\Access\HandlesAuthorization;

class DeliveryPolicy
{
    use HandlesAuthorization;

    public function before(User $user, string $ability)
    {
        if ($user->isAdmin()) {
            return true;
        }
    }

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['city_manager', 'dispatcher', 'driver', 'customer']);
    }

    public function view(User $user, Delivery $delivery): bool
    {
        if ($user->hasRole('city_manager')) {
            return $delivery->city_id === $user->city_id;
        }

        if ($user->hasRole('dispatcher')) {
            return $delivery->created_by === $user->id;
        }

        if ($user->hasRole('driver')) {
            return $delivery->assigned_driver_id === optional($user->driver)->id;
        }

        if ($user->hasRole('customer')) {
            return $delivery->order && $delivery->order->customer_id === $user->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['city_manager', 'dispatcher']);
    }

    public function update(User $user, Delivery $delivery): bool
    {
        if ($user->hasRole('city_manager')) {
            return $delivery->city_id === $user->city_id;
        }

        if ($user->hasRole('dispatcher')) {
            return $delivery->created_by === $user->id;
        }

        if ($user->hasRole('driver')) {
            return $delivery->assigned_driver_id === optional($user->driver)->id;
        }

        return false;
    }

    public function delete(User $user, Delivery $delivery): bool
    {
        return false; // Admin handled in before()
    }
}
