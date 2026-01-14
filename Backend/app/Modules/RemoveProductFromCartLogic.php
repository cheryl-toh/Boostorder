<?php

namespace App\Modules;

use App\Repositories\CartRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RemoveProductFromCartLogic
{
    public function __construct(
        private CartRepository $cartRepository,
    ) {
    }

    public function execute(int $userId, Request $request): Collection {
        $request->validate([
            'product_id' => 'required|exists:product,id',
            'quantity' => 'required|integer|min:1',
        ]);
        $this->cartRepository->removeProductFromCart($userId, $request->product_id, $request->quantity);
        return $this->cartRepository->getAll($userId);
    }
}
