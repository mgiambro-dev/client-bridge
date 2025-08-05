<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Upload;
use Illuminate\Support\Facades\Auth;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'file' => 'required|file',
            'project_id' => 'nullable|exists:projects,id',
            'message_id' => 'nullable|exists:messages,id',
        ]);

        $path = $request->file('file')->store('uploads');

        return Upload::create([
            'user_id' => Auth::id(),
            'file_path' => $path,
            'project_id' => $data['project_id'] ?? null,
            'message_id' => $data['message_id'] ?? null,
        ]);
    }
}
