<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class FreelancerController extends Controller
{
    use AuthorizesRequests;

    public function index(): JsonResponse
    {
        $this->authorize('viewFreelancers', User::class);

        $freelancers = User::where('role', 'freelancer')->select('id', 'name', 'email')->get();

        return response()->json($freelancers);
    }
}
