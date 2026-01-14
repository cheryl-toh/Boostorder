<?php

namespace App\Modules;

use App\Repositories\ProductRepository;
use Illuminate\Http\JsonResponse;

class RetrieveProductLogic
{
    public function __construct(
        private ProductRepository $productRepository,
    ) {
    }

    public function execute(?int $id = null): JsonResponse {

        if ($id) {
            $product = $this->productRepository->find($id);
            if (!$product) {
                throw new \Exception('Product not found');
            }
            return response()->json(['data' => $product], 200);
        }

        return response()->json(['data' => $this->productRepository->all()], 200);
    }
}
