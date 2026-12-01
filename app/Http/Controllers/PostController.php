<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Topic;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return Post::with(['topic:id,title', 'user:id,name'])->paginate(15);
    }

    public function show(string $id)
    {
        return Post::with(['topic', 'user:id,name'])->findOrFail($id);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'topic_id' => 'required|integer|exists:topics,id',
            'content' => 'required|string|min:2',
        ]);

        $topic = Topic::findOrFail($data['topic_id']);

        abort_if($topic->status === 'closed', 403);

        $data['user_id'] = $request->user()->id;

        return response()->json(Post::create($data), 201);
    }

    public function update(Request $request, string $id)
    {
        $post = Post::findOrFail($id);

        abort_unless(
            $request->user()->id === $post->user_id ||
            $request->user()->role?->title === 'Admin',
            403
        );

        $data = $request->validate([
            'content' => 'required|string|min:2',
        ]);

        $post->update([...$data, 'is_edited' => true]);

        return $post;
    }

    public function destroy(Request $request, string $id)
    {
        $post = Post::findOrFail($id);

        abort_unless(
            $request->user()->id === $post->user_id ||
            $request->user()->role?->title === 'Admin',
            403
        );

        $post->delete();

        return response()->json(['status' => 'deleted']);
    }
}
