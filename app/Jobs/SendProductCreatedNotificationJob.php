<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\WarehouseProduct;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendProductCreatedNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly WarehouseProduct $product
    ) {}

    public function handle(): void
    {
        Log::info('Новий товар додано на склад', [
            'product_id' => $this->product->id,
            'sku' => $this->product->sku,
            'name' => $this->product->name,
            'owner_id' => $this->product->user_id,
        ]);
    }
}
