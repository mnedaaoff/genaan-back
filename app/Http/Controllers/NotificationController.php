<?php
namespace App\Http\Controllers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
class NotificationController extends Controller
{
    public function index(): JsonResponse { return response()->json(['message' => 'index() scaffolded']); }
    public function markAsRead(Request $request): JsonResponse { return response()->json(['message' => 'markAsRead() scaffolded']); }
}
