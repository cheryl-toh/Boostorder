<?php

namespace App\Http\Controllers;

use App\Modules\AddProductToCartLogic;
use App\Modules\RemoveProductFromCartLogic;
use App\Modules\RetrieveCartForUserLogic;
use App\Modules\UpdateCartQuantityLogic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        private RetrieveCartForUserLogic $retrieveCartForUserLogic,
        private AddProductToCartLogic $addProductToCartLogic,
        private RemoveProductFromCartLogic $removeProductFromCartLogic,
        private UpdateCartQuantityLogic $updateCartQuantityLogic,
    ) {
    }

    public function getByUser(Request $request): JsonResponse {
        return response()->json(['data' => $this->retrieveCartForUserLogic->execute($request->user()->id)], 200);
    }

    public function addProduct(Request $request): JsonResponse {
        return response()->json(['data' => $this->addProductToCartLogic->execute($request->user()->id, $request)], 200);
    }

    public function removeProduct(Request $request): JsonResponse {
        return response()->json(['data' => $this->removeProductFromCartLogic->execute($request->user()->id, $request)], 200);
    }

    public function updateQuantity(Request $request): JsonResponse {
        return response()->json(['data' => $this->updateCartQuantityLogic->execute($request->user()->id, $request)], 200);
    }
}
