<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => [
                ['id' => 1, 'name' => 'Technology'],
                ['id' => 2, 'name' => 'Gaming'],
                ['id' => 3, 'name' => 'Sports'],
                ['id' => 4, 'name' => 'Education'],
                ['id' => 5, 'name' => 'Movies'],
            ],
        ], 200);
    }
}
