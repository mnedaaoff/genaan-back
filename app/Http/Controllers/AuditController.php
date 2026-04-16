<?php
namespace App\Http\Controllers;
use Illuminate\Http\JsonResponse;
class AuditController extends Controller
{
    public function index(): JsonResponse { return response()->json(['message' => 'index() scaffolded']); }
    public function logAction(): bool { return true; }
}
