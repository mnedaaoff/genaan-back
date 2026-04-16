<?php
namespace App\Http\Controllers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
class PlantCareController extends Controller
{
    public function show(int $id): JsonResponse { return response()->json(['message' => 'show() scaffolded', 'product_id' => $id]); }
    public function store(Request $request, int $id): JsonResponse { return response()->json(['message' => 'store() scaffolded', 'product_id' => $id]); }
    public function update(Request $request, int $id): JsonResponse { return response()->json(['message' => 'update() scaffolded', 'product_id' => $id]); }
}
