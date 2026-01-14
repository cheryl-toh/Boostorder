<?php

namespace App\Repositories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;

class OrderRepository extends BaseRepository
{
    public function __construct(Order $order)
    {
        parent::__construct($order);
    }

    public function getOrderById(int $orderId): Order
    {
        return $this->model->where('id', $orderId)
            ->with(['items.product'])
            ->first();
    }

    public function getOrdersByUserId(int $userId): Collection
    {
        return $this->model->where('user_id', $userId)
            ->with(['items.product'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function createOrder(int $userId, float $total, string $status = 'pending'): Order
    {
        return $this->create([
            'user_id' => $userId,
            'total' => $total,
            'status' => $status,
        ]);
    }

    public function updateOrderStatus(int $orderId, string $status): Order
    {
        $order = $this->find($orderId);
        $order->status = $status;
        $order->save();
        
        return $order;
    }
}
