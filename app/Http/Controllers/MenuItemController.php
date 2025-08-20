<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuItemController extends Controller
{
    public function index()
    {
        return MenuItem::with('category')->get();
    }

    public function show(MenuItem $menu_item)
    {
        return $menu_item->load('category');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'discount_price' => 'nullable|numeric',
            'is_discount' => 'required|boolean',
            'cover_image' => 'nullable|image',
            'category_id' => 'required|exists:categories,id',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('menu_items', 'public');
        }

        $menuItem = MenuItem::create($validated);
        return response()->json($menuItem->load('category'), 201);
    }

    public function update(Request $request, MenuItem $menu_item)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric',
            'discount_price' => 'nullable|numeric',
            'is_discount' => 'sometimes|boolean',
            'cover_image' => 'nullable|image',
            'category_id' => 'sometimes|exists:categories,id',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($menu_item->cover_image) {
                Storage::disk('public')->delete($menu_item->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('menu_items', 'public');
        }

        $menu_item->update($validated);
        return response()->json($menu_item->load('category'));
    }

    public function destroy(MenuItem $menu_item)
    {
        if ($menu_item->cover_image) {
            Storage::disk('public')->delete($menu_item->cover_image);
        }
        $menu_item->delete();
        return response()->noContent();
    }
}