<?php

namespace App\Http\Controllers;

use App\Modules\Checkout\CheckoutLogic;
use App\Modules\Order\RetrieveOrdersLogic;
use App\Modules\Order\PayOrderLogic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private CheckoutLogic $checkoutLogic,
        private RetrieveOrdersLogic $retrieveOrdersLogic,
        private PayOrderLogic $payOrderLogic,
    ) {
    }

    public function getByUser(Request $request): JsonResponse
    {
        return $this->retrieveOrdersLogic->execute($request);
    }

    public function getById(Request $request, int $orderId): JsonResponse
    {
        return $this->retrieveOrdersLogic->execute($request, $orderId);
    }

    public function createOrder(Request $request): JsonResponse
    {
        return $this->checkoutLogic->execute($request);
    }

    public function payOrder(Request $request, int $orderId): JsonResponse
    {
        return $this->payOrderLogic->execute($request, $orderId);
    }
}
