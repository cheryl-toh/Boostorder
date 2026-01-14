<?php

namespace App\Modules\Order;

use App\Repositories\OrderRepository;
use Illuminate\Http\JsonResponse;

class RetrieveOrdersLogic
{
    public function __construct(
        private OrderRepository $orderRepository,
    ) {
    }

    public function execute($request, ?int $orderId = null): JsonResponse
    {
        $userId = $request->user()->id;

        if ($orderId) {
            $order = $this->orderRepository->getOrderById($orderId);
            if (!$order) {
                return response()->json(['message' => 'Order not found'], 404);
            }
            return response()->json(['data' => $order], 200);
        }
        $orders = $this->orderRepository->getOrdersByUserId($userId);

        return response()->json([
            'message' => 'Orders retrieved successfully',
            'data' => $orders
        ], 200);
    }
}
