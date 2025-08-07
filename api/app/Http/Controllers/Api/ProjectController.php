<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        return Project::with(['client', 'freelancer'])->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'client_id' => 'required|exists:users,id',
            'freelancer_id' => 'required|exists:users,id',
        ]);

 //       $data['freelancer_id'] = Auth::id();

        return Project::create($data);
    }

    public function show(Project $project)
    {
        return $project->load(['client', 'freelancer', 'invoices']);
    }

    public function update(Request $request, Project $project)
    {
        $project->update($request->only(['name', 'description', 'status']));
        return $project;
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return response()->noContent();
    }
}
