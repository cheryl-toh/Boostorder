<?php

namespace App\Modules\Checkout;

use App\Repositories\CartRepository;
use App\Repositories\OrderRepository;
use App\Repositories\OrderItemRepository;
use App\Repositories\ProductRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Exception;

class CheckoutLogic
{
    public function __construct(
        private CartRepository $cartRepository,
        private OrderRepository $orderRepository,
        private OrderItemRepository $orderItemRepository,
        private ProductRepository $productRepository,
    ) {
    }

    public function execute($request): JsonResponse
    {
        try {
            $userId = $request->user()->id;

            // Get all cart items for the user
            $cartItems = $this->cartRepository->getAll($userId);

            if ($cartItems->isEmpty()) {
                throw new Exception('Cart is empty', 400);
            }

            // Begin transaction
            DB::beginTransaction();

            // Calculate total price
            $total = 0;
            $orderItemsData = [];

            foreach ($cartItems as $cartItem) {

                $itemTotal = $cartItem->price * $cartItem->quantity;
                $total += $itemTotal;

                $orderItemsData[] = [
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price,
                ];
            }

            // Create order
            $order = $this->orderRepository->createOrder($userId, $total);

            // Create order items
            foreach ($orderItemsData as $itemData) {
                $this->orderItemRepository->createOrderItem(
                    $order->id,
                    $itemData['product_id'],
                    $itemData['quantity'],
                    $itemData['price']
                );
            }

            // Clear cart after successful order
            $this->cartRepository->clearCart($userId);

            // Commit transaction
            DB::commit();

            // Load order with items and products for response
            $order->load(['items.product']);

            return response()->json([
                'message' => 'Order created successfully',
                'data' => $order
            ], 201);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create order',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
