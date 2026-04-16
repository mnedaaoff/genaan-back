<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(): JsonResponse
    {
        $faqs = Faq::orderBy('sort_order')->orderBy('id')->get();
        return response()->json(['data' => $faqs]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'question'   => ['required', 'string', 'max:500'],
            'answer'     => ['required', 'string'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $faq = Faq::create([
            'question'   => $data['question'],
            'answer'     => $data['answer'],
            'sort_order' => $data['sort_order'] ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['data' => $faq], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $faq  = Faq::findOrFail($id);
        $data = $request->validate([
            'question'   => ['sometimes', 'string', 'max:500'],
            'answer'     => ['sometimes', 'string'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $faq->update(array_merge($data, ['updated_at' => now()]));

        return response()->json(['data' => $faq->fresh()]);
    }

    public function destroy(int $id): JsonResponse
    {
        Faq::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted.']);
    }
}
