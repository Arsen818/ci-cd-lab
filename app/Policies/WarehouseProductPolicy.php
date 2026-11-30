<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use App\Models\WarehouseProduct;

class WarehouseProductPolicy
{
    public function create(?User $user): bool
    {
        return $user !== null || request()->hasHeader('X-App-Client');
    }

    public function delete(User $user, WarehouseProduct $product): bool
    {
        return $user->id !== null;
    }
}
