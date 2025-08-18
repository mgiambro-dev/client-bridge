<?php

namespace App\Http\Controllers\Api;

use App\Models\Project;
use App\Http\Requests\ProjectRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;

class ProjectController extends Controller
{
    use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;

    /**
     * List projects based on role.
     */
    public function index()
    {
        $user = Auth::user();

        $projects = Project::with(['client', 'freelancer'])
            ->when($user->role === 'client', fn($q) => $q->where('client_id', $user->id))
            ->when($user->role === 'freelancer', fn($q) => $q->where('freelancer_id', $user->id))
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($projects);
    }

    /**
     * Create a project.
     */
    public function store(ProjectRequest $request)
    {
        $this->authorize('create', Project::class);

        $user = Auth::user();
        $data = $request->validated();

        // If client, ensure they are set as owner
        if ($user->role === 'client') {
            $data['client_id'] = $user->id;

            // Auto-select a freelancer if none provided
            if (empty($data['freelancer_id'])) {
                $freelancer = User::where('role', 'freelancer')->first();
                if ($freelancer) {
                    $data['freelancer_id'] = $freelancer->id;
                } else {
                    return response()->json([
                        'error' => 'No available freelancer to assign.'
                    ], 400);
                }
            }
        }

        $project = Project::create($data);

        return response()->json($project->load(['client', 'freelancer']), 201);
    }


    /**
     * Show a project.
     */
    public function show(Project $project)
    {
        $this->authorize('view', $project);

        return response()->json($project->load(['client', 'freelancer', 'invoices']));
    }

    /**
     * Update a project.
     */
    public function update(ProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);

        $project->update($request->validated());

        return response()->json($project->load(['client', 'freelancer']));
    }

    /**
     * Delete a project.
     */
    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        $project->delete();

        return response()->json(null, 204);
    }

    public function projectsByClient(User $client)
    {
        $user = Auth::user();

        // Only admins or the client themselves can fetch
        if ($user->role !== 'admin' && $user->id !== $client->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $projects = Project::where('client_id', $client->id)
            ->select('id', 'name')
            ->get();

        return response()->json($projects);
    }
}
