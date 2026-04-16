<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    /** Public: Submit a consultation request */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:200'],
            'email'        => ['required', 'email', 'max:200'],
            'phone'        => ['nullable', 'string', 'max:50'],
            'space_type'   => ['nullable', 'string', 'max:100'],
            'budget'       => ['nullable', 'string', 'max:100'],
            'message'      => ['nullable', 'string'],
        ]);

        $consultation = Consultation::create(array_merge($data, [
            'status'     => 'pending',
            'created_at' => now(),
        ]));

        return response()->json(['data' => $consultation, 'message' => 'Request submitted successfully.'], 201);
    }

    /** Admin: List all consultation requests */
    public function index(Request $request): JsonResponse
    {
        $status = $request->query('status');

        $query = Consultation::orderByDesc('id');
        if ($status) {
            $query->where('status', $status);
        }

        return response()->json(['data' => $query->get()]);
    }

    /** Admin: Update status */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $consultation = Consultation::findOrFail($id);
        $data = $request->validate([
            'status' => ['required', 'in:pending,reviewed,completed,cancelled'],
        ]);

        $consultation->update(['status' => $data['status']]);

        return response()->json(['data' => $consultation->fresh()]);
    }
}
