<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MessageResource;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class MessageController extends Controller
{
    public function index(Project $project): AnonymousResourceCollection
    {
        // Return messages for the project, newest last
        $messages = $project->messages()
            ->with(['sender', 'attachments'])
            ->latest()
            ->get();

        return MessageResource::collection($messages);
    }

    public function store(Request $request, Project $project): MessageResource
    {
        $request->validate([
            'body' => 'nullable|string',
            'file' => 'nullable|file|max:10240|mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/plain,image/jpeg,image/png,application/octet-stream',
        ]);

        // Create the message first
        $message = $project->messages()->create([
            'sender_id' => $request->user()->id,
            'body' => $request->input('body'),
        ]);

        // Handle file upload if present
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('attachments', 'private'); // save in storage/app/private/attachments

            $mimeType = $file->getClientMimeType() ?? File::mimeType($file->getPathname());

            Log::info($mimeType);

            $message->attachments()->create([
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'mime_type' => $mimeType,
                'size' => $file->getSize(),
            ]);
        }

        return new MessageResource($message->load(['sender','attachments']));
    }
}
