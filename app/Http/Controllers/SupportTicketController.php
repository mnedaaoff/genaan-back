<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SupportTicketController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = max(1, min((int) $request->integer('per_page', 20), 100));
        $status = trim((string) $request->query('status', ''));

        $tickets = SupportTicket::query()
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->orderByDesc('last_message_at')
            ->paginate($perPage);

        return response()->json($tickets);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,resolved,not_solved'],
        ]);

        $ticket = SupportTicket::query()->findOrFail($id);
        $ticket->update($data);

        return response()->json($ticket);
    }
}

