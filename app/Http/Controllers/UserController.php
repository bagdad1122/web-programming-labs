<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return User::with('role')->paginate(15);
    }

    public function show(string $id)
    {
        return User::with(['role', 'admin'])->findOrFail($id);
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $user->update($request->validate([
            'status' => 'required|in:active,banned',
        ]));

        return $user;
    }
}
