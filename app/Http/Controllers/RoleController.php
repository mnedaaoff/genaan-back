<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(): JsonResponse { return response()->json(['message' => 'index() scaffolded']); }
    public function store(Request $request): JsonResponse { return response()->json(['message' => 'store() scaffolded']); }
    public function assignRoleToUser(Request $request, int $id): JsonResponse { return response()->json(['message' => 'assignRoleToUser() scaffolded', 'user_id' => $id]); }
}
