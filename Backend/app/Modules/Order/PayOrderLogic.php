<?php

namespace App\Modules\Order;

use App\Repositories\OrderRepository;
use Illuminate\Http\JsonResponse;
use Exception;

class PayOrderLogic
{
    public function __construct(
        private OrderRepository $orderRepository,
    ) {
    }

    public function execute($request, int $orderId): JsonResponse
    {
        try {
            $userId = $request->user()->id;
            
            // Find the order
            $order = $this->orderRepository->find($orderId);
            
            if (!$order) {
                return response()->json([
                    'message' => 'Order not found'
                ], 404);
            }
            
            // Verify the order belongs to the authenticated user
            if ($order->user_id !== $userId) {
                return response()->json([
                    'message' => 'Unauthorized to pay this order'
                ], 403);
            }
            
            // Check if order is already completed or cancelled
            if ($order->status === 'completed') {
                return response()->json([
                    'message' => 'Order is already completed'
                ], 400);
            }
            
            if ($order->status === 'cancelled') {
                return response()->json([
                    'message' => 'Cannot pay for a cancelled order'
                ], 400);
            }
            
            // Update order status to completed
            $order = $this->orderRepository->updateOrderStatus($orderId, 'completed');
            
            // Load order with items and products for response
            $order->load(['items.product']);
            
            return response()->json([
                'message' => 'Payment successful, order completed',
                'data' => $order
            ], 200);
            
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Payment failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
