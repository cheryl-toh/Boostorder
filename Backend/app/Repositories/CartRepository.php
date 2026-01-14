<?php

namespace App\Repositories;

use App\Models\Cart;
use Illuminate\Database\Eloquent\Collection;

class CartRepository extends BaseRepository
{
    public function __construct(Cart $cart)
    {
        parent::__construct($cart);
    }

    public function getAll(int $userId): Collection
    {
        return $this->model->where('user_id', $userId)
        ->leftJoin('product', 'cart.product_id', '=', 'product.id')
        ->select('cart.*', 'product.*')
        ->get();
    }

    public function findByUserIdAndProductId(int $userId, int $productId): ?Cart
    {
        return Cart::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();
    }

    public function addProduct(int $userId, int $productId, int $quantity): Cart
    {
        return $this->create([
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => $quantity,
        ]);
    }

    public function updateProduct(int $userId, int $productId, int $quantity): Cart
    {
        $cart = $this->findByUserIdAndProductId($userId, $productId);
        $cart->quantity = $quantity;
        $cart->save();

        return $cart;
    }

    public function removeProductFromCart(int $userId, int $productId, int $quantity): void
    {
        $cart = $this->findByUserIdAndProductId($userId, $productId);
        $cart->quantity = $cart->quantity - $quantity;
        $cart->save();
    }

    public function clearCart(int $userId): void
    {
        $this->model->where('user_id', $userId)->delete();
    }
}
