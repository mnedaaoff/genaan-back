<?php
namespace App\Http\Controllers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
class ProductAttributeController extends Controller
{
    public function index(int $id): JsonResponse { return response()->json(['message' => 'index() scaffolded', 'product_id' => $id]); }
    public function store(Request $request, int $id): JsonResponse { return response()->json(['message' => 'store() scaffolded', 'product_id' => $id]); }
}
