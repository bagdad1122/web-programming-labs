<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        return Tag::withCount('topics')->get();
    }

    public function show(string $id)
    {
        return Tag::with('topics.category')->findOrFail($id);
    }

    public function store(Request $request)
    {
        return response()->json(Tag::create($request->validate([
            'name' => 'required|string|max:255|unique:tags',
            'slug' => 'required|string|max:255|unique:tags',
        ])), 201);
    }

    public function update(Request $request, string $id)
    {
        $tag = Tag::findOrFail($id);

        $tag->update($request->validate([
            'name' => 'sometimes|string|max:255|unique:tags,name,'.$tag->id,
            'slug' => 'sometimes|string|max:255|unique:tags,slug,'.$tag->id,
        ]));

        return $tag;
    }

    public function destroy(string $id)
    {
        Tag::findOrFail($id)->delete();

        return response()->json(['status' => 'deleted']);
    }
}
