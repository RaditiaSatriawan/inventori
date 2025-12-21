<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemApiController extends Controller
{
    // GET /api/items
    public function index()
    {
        return response()->json(
            Item::with('suppliers')->get(),
            200
        );
    }

    // POST /api/items
    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|unique:items',
            'name' => 'required',
            'quantity' => 'required|integer',
            'price' => 'required|numeric',
            'supplier_ids' => 'array'
        ]);

        $item = Item::create($data);

        if ($request->supplier_ids) {
            $item->suppliers()->sync($request->supplier_ids);
        }

        return response()->json([
            'message' => 'Item berhasil ditambahkan',
            'data' => $item
        ], 201);
    }

    // GET /api/items/{id}
    public function show($id)
    {
        $item = Item::with('suppliers')->findOrFail($id);

        return response()->json($item, 200);
    }

    // DELETE /api/items/{id}
    public function destroy($id)
    {
        Item::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Item berhasil dihapus'
        ], 200);
    }
}
