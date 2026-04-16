<?php
namespace App\Http\Controllers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
class ReviewController extends Controller
{
    public function index(int $id): JsonResponse { return response()->json(['message' => 'index() scaffolded', 'product_id' => $id]); }
    public function store(Request $request): JsonResponse { return response()->json(['message' => 'store() scaffolded']); }
    public function destroy(int $id): JsonResponse { return response()->json(['message' => 'destroy() scaffolded', 'id' => $id]); }
}
