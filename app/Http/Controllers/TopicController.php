<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class TopicController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $topics = Topic::with([
            'category:id,name',
            'user:id,name',
            'tags:id,name',
        ])
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('title', 'like', '%'.$request->input('q').'%');
            })
            ->latest('id')
            ->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => $topics,
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $topic = Topic::with([
            'category',
            'user:id,name',
            'tags',
            'posts.user:id,name',
        ])->find((int) $id);

        if (! $topic) {
            return response()->json([
                'status' => 'error',
                'message' => 'Topic not found.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $topic,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'content' => ['required', 'string', 'min:5'],
            'status' => ['required', 'in:open,closed'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);

        $topic = DB::transaction(function () use ($validated, $request) {
            $data = Arr::except($validated, ['tags']);

            if ($request->user()) {
                $data['user_id'] = $request->user()->id;
            }

            $topic = Topic::create($data);

            $topic->tags()->sync($validated['tags'] ?? []);

            $topic->posts()->create([
                'user_id' => $topic->user_id,
                'content' => $topic->content,
            ]);

            return $topic;
        });

        $topic->load(['category', 'user:id,name', 'tags', 'posts']);

        return response()->json([
            'status' => 'created',
            'data' => $topic,
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $topic = Topic::findOrFail((int) $id);

        abort_unless(
            $request->user()->id === $topic->user_id ||
            $request->user()->role?->title === 'Admin',
            403
        );

        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'min:3', 'max:255'],
            'content' => ['sometimes', 'string', 'min:5'],
            'status' => ['sometimes', 'in:open,closed'],
            'category_id' => ['sometimes', 'integer', 'exists:categories,id'],
            'tags' => ['sometimes', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);

        DB::transaction(function () use ($topic, $validated) {
            $topic->update(Arr::except($validated, ['tags']));

            if (array_key_exists('tags', $validated)) {
                $topic->tags()->sync($validated['tags']);
            }
        });

        return response()->json([
            'status' => 'updated',
            'data' => $topic->load(['category', 'tags']),
        ]);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $topic = Topic::findOrFail((int) $id);

        abort_unless(
            $request->user()->id === $topic->user_id ||
            $request->user()->role?->title === 'Admin',
            403
        );

        $topic->delete();

        return response()->json(['status' => 'deleted']);
    }
}
