<?php

namespace App\Modules;

use App\Models\Cart;
use App\Repositories\CartRepository;
use App\Repositories\ProductRepository;
use Illuminate\Http\Request;

class AddProductToCartLogic
{
    public function __construct(
        private ProductRepository $productRepository,
        private CartRepository $cartRepository,
    ) {
    }

    public function execute(int $userId, Request $request): Cart {

        $request->validate([
            'product_id' => 'required|exists:product,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = $this->productRepository->find($request->product_id);
        if (!$product) {
            throw new \Exception('Product not found');
        }

        $cart = $this->cartRepository->findByUserIdAndProductId($userId, $product->id);

        if ($cart) {
            return $this->cartRepository->updateProduct($userId, $product->id, $cart->quantity + $request->quantity);
        }
        return $this->cartRepository->addProduct($userId, $product->id, $request->quantity);
    }
}
