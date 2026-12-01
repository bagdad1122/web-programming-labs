<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TopicController extends Controller
{
    private array $topics = [
        [
            'id' => 1,
            'title' => 'PHP Programming',
            'content' => 'Discussion about PHP development',
            'status' => 'open',
            'createdAt' => '2026-11-30',
        ],
        [
            'id' => 2,
            'title' => 'Laravel Framework',
            'content' => 'Discussion about Laravel',
            'status' => 'open',
            'createdAt' => '2026-11-30',
        ],
        [
            'id' => 3,
            'title' => 'Web Development',
            'content' => 'Modern web technologies',
            'status' => 'closed',
            'createdAt' => '2026-12-01',
        ],
    ];

    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->topics,
        ], 200);
    }

    public function show(string $id): JsonResponse
    {
        foreach ($this->topics as $topic) {
            if ($topic['id'] === (int) $id) {
                return response()->json([
                    'status' => 'success',
                    'data' => $topic,
                ], 200);
            }
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Topic not found.',
        ], 404);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'content' => ['required', 'string', 'min:5'],
            'status' => ['required', 'in:open,closed'],
            'createdAt' => ['required', 'date_format:Y-m-d'],
        ]);

        $newTopic = [
            'id' => count($this->topics) + 1,
            ...$validated,
        ];

        $this->topics[] = $newTopic;

        return response()->json([
            'status' => 'created',
            'data' => $newTopic,
        ], 201);
    }
}
