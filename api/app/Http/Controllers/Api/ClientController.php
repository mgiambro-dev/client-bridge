<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('viewClients', User::class);

        $user = Auth::user();

        if ($user->role !== 'client') {
            $clients = User::where('role', 'client')->select('id', 'name', 'email')->get();
        } else {
            // client sees only themselves
            $clients = collect([$user]);
        }

        return response()->json($clients);
    }
}
