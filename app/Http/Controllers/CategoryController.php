<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => Category::withCount('topics')->get(),
        ]);
    }

    public function show(string $id)
    {
        return Category::with('topics.tags')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'slug' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        return response()->json(Category::create($data), 201);
    }

    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $category->update($request->validate([
            'name' => 'sometimes|string|max:255|unique:categories,name,'.$category->id,
            'slug' => 'sometimes|string|max:255|unique:categories,slug,'.$category->id,
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]));

        return $category;
    }

    public function destroy(string $id)
    {
        Category::findOrFail($id)->delete();

        return response()->json(['status' => 'deleted']);
    }
}
