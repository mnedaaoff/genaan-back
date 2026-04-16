<?php
namespace App\Http\Controllers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
class InventoryController extends Controller
{
    public function getStock(int $productId): JsonResponse { return response()->json(['message' => 'getStock() scaffolded', 'product_id' => $productId]); }
    public function addStock(Request $request): JsonResponse { return response()->json(['message' => 'addStock() scaffolded']); }
    public function reserveStock(Request $request): JsonResponse { return response()->json(['message' => 'reserveStock() scaffolded']); }
    public function releaseStock(Request $request): JsonResponse { return response()->json(['message' => 'releaseStock() scaffolded']); }
}
