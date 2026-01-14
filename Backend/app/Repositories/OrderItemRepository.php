<?php

namespace App\Repositories;

use App\Models\OrderItem;

class OrderItemRepository extends BaseRepository
{
    public function __construct(OrderItem $orderItem)
    {
        parent::__construct($orderItem);
    }

    public function createOrderItem(int $orderId, int $productId, int $quantity, float $price): OrderItem
    {
        return $this->create([
            'order_id' => $orderId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'price' => $price,
        ]);
    }

    public function createMultipleOrderItems(array $items): bool
    {
        return OrderItem::insert($items);
    }
}
