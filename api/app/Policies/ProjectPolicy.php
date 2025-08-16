<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Project;

class ProjectPolicy
{
    /**
     * Determine if the user can view the project.
     */
    public function view(User $user, Project $project): bool
    {
        // Admin can view all, client/freelancer can view their own projects
        return $user->role === 'admin'
            || $user->id === $project->client_id
            || $user->id === $project->freelancer_id;
    }

    /**
     * Determine if the user can create a project.
     */
    public function create(User $user): bool
    {
        // Only admin or client can create
        return $user->role === 'admin' || $user->role === 'client';
    }

    /**
     * Determine if the user can update the project.
     */
    public function update(User $user, Project $project): bool
    {
        // Admin or the client/freelancer associated with the project
        return $user->role === 'admin'
            || ($user->role === 'client' && $project->client_id === $user->id)
            || ($user->role === 'freelancer' && $project->freelancer_id === $user->id);
    }

    /**
     * Determine if the user can delete the project.
     */
    public function delete(User $user, Project $project): bool
    {
        // Admin or the client who owns the project
        return $user->role === 'admin'
            || ($user->role === 'client' && $project->client_id === $user->id);
    }
}
