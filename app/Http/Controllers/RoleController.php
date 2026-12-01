<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        return Role::withCount('users')->get();
    }

    public function show(string $id)
    {
        return Role::withCount('users')->findOrFail($id);
    }

    public function store(Request $request)
    {
        return response()->json(Role::create($request->validate([
            'title' => 'required|string|max:255|unique:roles',
            'description' => 'nullable|string',
        ])), 201);
    }

    public function update(Request $request, string $id)
    {
        $role = Role::findOrFail($id);

        $role->update($request->validate([
            'description' => 'nullable|string',
        ]));

        return $role;
    }

    public function destroy(string $id)
    {
        $role = Role::findOrFail($id);

        abort_if(in_array($role->title, ['Admin', 'User'], true), 403);

        $role->delete();

        return response()->json(['status' => 'deleted']);
    }
}
