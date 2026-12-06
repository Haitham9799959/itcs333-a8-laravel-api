<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // 1. Get all items
    public function index()
    {
        $items = Item::all();

        return response()->json(['data' => $items], 200);
    }

    // 2. Create a new item
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $item = Item::create($validated);

        return response()->json(['data' => $item], 201);
    }

    // 3. Get one item
    public function show(string $id)
    {
        $item = Item::findOrFail($id);

        return response()->json(['data' => $item], 200);
    }

    // 4. Update an item
    public function update(Request $request, string $id)
    {
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $item->update($validated);

        return response()->json(['data' => $item], 200);
    }

    // 5. Delete an item
    public function destroy(string $id)
    {
        $item = Item::findOrFail($id);

        $item->delete();

        return response()->json([
            'message' => 'Item deleted successfully'
        ], 200);
    }
}
