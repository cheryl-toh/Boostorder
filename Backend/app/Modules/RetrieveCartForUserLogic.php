<?php

namespace App\Modules;

use App\Models\Cart;
use App\Models\Product;
use App\Repositories\CartRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;

class RetrieveCartForUserLogic
{

    public function __construct(
        private CartRepository $cartRepository,
    ) {
    }

    public function execute(int $userId): array {
        $cartItems = $this->cartRepository->getAll($userId);
        
        // Calculate total
        $total = 0;
        $itemCount = 0;
        
        foreach ($cartItems as $item) {
            $itemTotal = $item->price * $item->quantity;
            $total += $itemTotal;
            $itemCount += $item->quantity;
        }
        
        return [
            'items' => $cartItems,
            'summary' => [
                'total' => round($total, 2),
                'item_count' => $itemCount,
                'unique_products' => $cartItems->count(),
            ]
        ];
    }
}
