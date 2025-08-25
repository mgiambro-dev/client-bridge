<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MessageAttachment;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\ResponseFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AttachmentController extends Controller
{
    use AuthorizesRequests;

    public function download(MessageAttachment $attachment, Request $request): BinaryFileResponse
    {
        $user = $request->user();

        $message = $attachment->message;

        $this->authorize('view', $attachment);

        // Check if the user is part of the project or admin
        if (
            $user->id !== $message->project->client_id &&
            $user->id !== $message->project->freelancer_id &&
            !$user->hasRole('admin')
        ) {
            abort(403, 'Unauthorized');
        }

        // Serve the file from the private disk
        if (!Storage::disk('private')->exists($attachment->file_path)) {
            abort(404, 'File not found');
        }

        $path = Storage::disk('private')->path($attachment->file_path);

        return response()->download($path, $attachment->file_name);
    }

    public function signedUrl(MessageAttachment $attachment, Request $request): JsonResponse
    {
        $user = $request->user();
        $message = $attachment->message;

        // Check project membership or admin role
        if (
            $user->id !== $message->project->client_id &&
            $user->id !== $message->project->freelancer_id &&
            !$user->hasRole('admin')
        ) {
            abort(403, 'Unauthorized');
        }

        // Check file exists
        if (!Storage::disk('private')->exists($attachment->file_path)) {
            abort(404, 'File not found');
        }

        // Generate a temporary signed URL (valid 5 minutes)
        $url = URL::temporarySignedRoute(
            'attachments.download',
            now()->addMinutes(5),
            ['attachment' => $attachment->id]
        );

        return response()->json(['url' => $url]);
    }
}
