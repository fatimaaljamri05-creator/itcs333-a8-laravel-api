<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Item::all(), 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $item = Item::create($validated);

        return response()->json($item, 201);
    }

    public function show(string $id): JsonResponse
    {
        $item = Item::findOrFail($id);

        return response()->json($item, 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $item = Item::findOrFail($id);

        $isPartial = $request->isMethod('patch');
        $rulePresence = $isPartial ? 'sometimes' : 'required';

        $validated = $request->validate([
            'name' => [$rulePresence, 'string', 'max:255'],
            'price' => [$rulePresence, 'numeric', 'min:0'],
            'stock' => [$rulePresence, 'integer', 'min:0'],
        ]);

        $item->update($validated);

        return response()->json($item->fresh(), 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return response()->json(['message' => 'Item deleted'], 200);
    }
}