<?php

namespace App\Http\Controllers;

use App\Modules\RetrieveProductLogic;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        private RetrieveProductLogic $retrieveProductLogic,
    ) {
    }
    public function getAll(Request $request) {
        return $this->retrieveProductLogic->execute();
    }

    public function getById(Request $request, $id) {
        return $this->retrieveProductLogic->execute($id);
    }
}
