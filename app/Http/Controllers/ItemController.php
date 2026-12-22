<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Item::all()], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
        ]);

        $item = Item::create($validated);

        return response()->json($item->fresh(), 201);
    }

    public function show(string $id): JsonResponse
    {
        return response()->json(Item::findOrFail($id), 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $item = Item::findOrFail($id);

        $presence = $request->isMethod('patch') ? 'sometimes' : 'required';

        $validated = $request->validate([
            'name' => [$presence, 'string', 'max:255'],
            'price' => [$presence, 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
        ]);

        $item->update($validated);

        return response()->json($item->fresh(), 200);
    }

    public function destroy(string $id): JsonResponse
    {
        Item::findOrFail($id)->delete();

        return response()->json(['message' => 'Item deleted'], 200);
    }
}