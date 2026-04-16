<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(): JsonResponse { return response()->json(['message' => 'index() scaffolded']); }
    public function show(int $id): JsonResponse { return response()->json(['message' => 'show() scaffolded', 'id' => $id]); }
    public function update(Request $request, int $id): JsonResponse { return response()->json(['message' => 'update() scaffolded', 'id' => $id]); }
    public function destroy(int $id): JsonResponse { return response()->json(['message' => 'destroy() scaffolded', 'id' => $id]); }
}
