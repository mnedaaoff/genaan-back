<?php
namespace App\Http\Controllers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
class CategoryController extends Controller
{
    public function index(): JsonResponse { return response()->json(['message' => 'index() scaffolded']); }
    public function store(Request $request): JsonResponse { return response()->json(['message' => 'store() scaffolded']); }
    public function update(Request $request, int $id): JsonResponse { return response()->json(['message' => 'update() scaffolded', 'id' => $id]); }
    public function destroy(int $id): JsonResponse { return response()->json(['message' => 'destroy() scaffolded', 'id' => $id]); }
}
