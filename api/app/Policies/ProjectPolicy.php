<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Project;

class ProjectPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function view(User $user, Project $project): bool
    {
        return $user->id === $project->freelancer_id || $user->id === $project->client_id;
    }

    public function update(User $user, Project $project): bool
    {
        return $user->id === $project->freelancer_id;
    }
}
