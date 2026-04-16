<?php
namespace App\Http\Controllers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
class ProductVariantController extends Controller
{
    public function index(int $id): JsonResponse { return response()->json(['message' => 'index() scaffolded', 'product_id' => $id]); }
    public function store(Request $request, int $id): JsonResponse { return response()->json(['message' => 'store() scaffolded', 'product_id' => $id]); }
    public function update(Request $request, int $id): JsonResponse { return response()->json(['message' => 'update() scaffolded', 'id' => $id]); }
    public function destroy(int $id): JsonResponse { return response()->json(['message' => 'destroy() scaffolded', 'id' => $id]); }
}
