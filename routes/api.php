<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * GET /api/items
     */
    public function index(): JsonResponse
    {
        return response()->json(Item::all(), 200);
    }

    /**
     * POST /api/items
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'quantity' => ['nullable', 'integer', 'min:0'],
        ]);

        $item = Item::create($validated);

        return response()->json($item, 201);
    }

    /**
     * GET /api/items/{id}
     */
    public function show(string $id): JsonResponse
    {
        $item = Item::findOrFail($id);

        return response()->json($item, 200);
    }

    /**
     * PUT /api/items/{id} (and PATCH /api/items/{id})
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $item = Item::findOrFail($id);

        $isPartial = $request->isMethod('patch');
        $sometimesOrRequired = $isPartial ? 'sometimes' : 'required';

        $validated = $request->validate([
            'name' => [$sometimesOrRequired, 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'price' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'quantity' => ['sometimes', 'nullable', 'integer', 'min:0'],
        ]);

        $item->update($validated);

        return response()->json($item->fresh(), 200);
    }

    /**
     * DELETE /api/items/{id}
     */
    public function destroy(string $id): JsonResponse
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return response()->json(['message' => 'Item deleted'], 200);
    }
}