<?php

namespace App\Http\Controllers\Api;

use App\Models\Project;
use App\Http\Requests\ProjectRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;

    /**
     * List projects based on role.
     */
    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();

        $query = Project::with(['client', 'freelancer'])
            ->when($user->role === 'client', fn($q) => $q->where('client_id', $user->id))
            ->when($user->role === 'freelancer', fn($q) => $q->where('freelancer_id', $user->id));

        if ($request->has('sort')) {
            $order = $request->get('order', 'desc');
            $query->orderBy($request->get('sort'), $order);
        }

        $projects = $query->paginate(10);

        return response()->json($projects);
    }

    /**
     * Create a project.
     */
    public function store(ProjectRequest $request): JsonResponse
    {
        $this->authorize('create', Project::class);

        $user = Auth::user();

        $data = $request->validated();

        if ($request->boolean('onboarding')) {
            if ($user->role === 'freelancer') $data['freelancer_id'] = $user->id;
            if ($user->role === 'client') $data['client_id'] = $user->id;
        }

        $project = Project::create($data);

        return response()->json($project->load(['client', 'freelancer']), 201);
    }


    /**
     * Show a project.
     */
    public function show(Project $project): JsonResponse
    {
        $this->authorize('view', $project);

        return response()->json($project->load(['client', 'freelancer', 'invoices']));
    }

    /**
     * Update a project.
     */
    public function update(ProjectRequest $request, Project $project):JsonResponse
    {
        $this->authorize('update', $project);

        $project->update($request->validated());

        return response()->json($project->load(['client', 'freelancer']));
    }

    /**
     * Delete a project.
     */
    public function destroy(Project $project): JsonResponse
    {
        $this->authorize('delete', $project);

        $project->delete();

        return response()->json(null, 204);
    }

    public function projectsByClient(User $client): JsonResponse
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

    public function projectsByFreelancer(User $freelancer): JsonResponse
    {
        $user = Auth::user();

        // Only admins or the client themselves can fetch
        if ($user->role !== 'admin' && $user->id !== $freelancer->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $projects = Project::where('freelancer_id', $freelancer->id)
            ->select('id', 'name')
            ->get();

        return response()->json($projects);
    }

    // For Admin
    public function all(): JsonResponse
    {
        $projects = Project::all() ->select('id', 'name');

        return response()->json($projects);
    }
}
