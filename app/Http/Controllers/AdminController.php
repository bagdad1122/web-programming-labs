<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Admin;

class AdminController extends Controller
{
    public function index()
    {
        return Admin::with('user:id,name')->get();
    }

    public function show(string $id)
    {
        return Admin::with(['user:id,name', 'reports'])->findOrFail($id);
    }
}
