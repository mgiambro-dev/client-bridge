<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $projectId = $request->query('project_id');
        return Message::where('project_id', $projectId)->with('sender')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'content' => 'required|string',
        ]);

        $data['sender_id'] = Auth::id();

        return Message::create($data);
    }
}
