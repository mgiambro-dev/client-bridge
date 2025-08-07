<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\User;

class FreelancerController extends Controller
{
       use AuthorizesRequests;
    
    public function index()
    {
        $this->authorize('viewAny', User::class);

        $freelancers = User::where('role', 'freelancer')
            ->select('id', 'name', 'email')
            ->get();

        return response()->json($freelancers);
    }
}
