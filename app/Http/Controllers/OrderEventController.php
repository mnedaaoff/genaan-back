<?php
namespace App\Http\Controllers;
use Illuminate\Http\JsonResponse;
class OrderEventController extends Controller
{
    public function index(int $id): JsonResponse { return response()->json(['message' => 'index() scaffolded', 'order_id' => $id]); }
    public function logEvent(): bool { return true; }
}
