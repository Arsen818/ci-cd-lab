<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use App\Models\WarehouseProduct;

class WarehouseProductPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, WarehouseProduct $product): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, WarehouseProduct $product): bool
    {
        return $user->id === $product->user_id;
    }

    public function delete(User $user, WarehouseProduct $product): bool
    {
        return $user->id === $product->user_id;
    }
}
