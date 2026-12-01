<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return Report::with(['user:id,name', 'post', 'admin'])->paginate(15);
    }

    public function show(string $id)
    {
        return Report::with(['user:id,name', 'post', 'admin'])->findOrFail($id);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'post_id' => 'required|integer|exists:posts,id',
            'reason' => 'required|string|min:5',
        ]);

        $data['user_id'] = $request->user()->id;
        $data['status'] = 'pending';

        return response()->json(Report::create($data), 201);
    }

    public function update(Request $request, string $id)
    {
        $report = Report::findOrFail($id);

        $data = $request->validate([
            'status' => 'required|in:pending,reviewed,resolved',
            'admin_id' => 'nullable|integer|exists:admins,id',
        ]);

        $data['resolved_at'] = $data['status'] === 'resolved'
            ? now()
            : null;

        $report->update($data);

        return $report;
    }
}
