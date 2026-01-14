<?php

namespace App\Modules;

use App\Models\Cart;
use App\Repositories\CartRepository;
use App\Repositories\ProductRepository;
use Illuminate\Http\Request;

class UpdateCartQuantityLogic
{
    public function __construct(
        private ProductRepository $productRepository,
        private CartRepository $cartRepository,
    ) {
    }

    public function execute(int $userId, Request $request): ?Cart {

        $request->validate([
            'product_id' => 'required|exists:product,id',
            'quantity' => 'required|integer|min:0',
        ]);

        $product = $this->productRepository->find($request->product_id);
        if (!$product) {
            throw new \Exception('Product not found');
        }

        $cart = $this->cartRepository->findByUserIdAndProductId($userId, $product->id);

        if (!$cart) {
            throw new \Exception('Product not in cart');
        }

        // If quantity is 0, remove the item from cart
        if ($request->quantity === 0) {
            $cart->delete();
            return null;
        }

        // Update to the exact quantity specified
        return $this->cartRepository->updateProduct($userId, $product->id, $request->quantity);
    }
}
