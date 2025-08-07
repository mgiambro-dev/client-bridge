<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ClientController extends Controller
{
    use AuthorizesRequests;
    
    public function index()
    {
        $this->authorize('viewAny', User::class);

        $clients = User::where('role', 'client')
            ->select('id', 'name', 'email')
            ->get();

        return response()->json($clients);
    }
}
