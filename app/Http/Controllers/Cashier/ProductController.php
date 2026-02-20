<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ProductController extends Controller
{
    #[OA\Get(
        path: "/cashier/products",
        operationId: "getCashierProductsList",
        tags: ["Cashier"],
        summary: "Get list of products for Cashier",
        description: "Returns list of active products for POS"
    )]
    #[OA\Response(
        response: 200,
        description: "Successful operation"
    )]
    public function index()
    {
        $products = Product::all();
        return response()->json([
            'status' => 'success',
            'data' => $products
        ]);
    }
}
