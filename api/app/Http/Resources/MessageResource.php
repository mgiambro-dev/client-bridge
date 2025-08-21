<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MessageResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'project_id'  => $this->project_id,
            'sender_id'   => $this->sender_id,
            'sender_name' => $this->sender?->name,
            'sender_email'=> $this->sender?->email,
            'body'        => $this->body,
            'created_at'  => $this->created_at,
            'updated_at'  => $this->updated_at,

            // Always include attachments
            'attachments' => $this->attachments->map(function ($att) {
                return [
                    'id'        => $att->id,
                    'file_name' => $att->file_name,
                    'file_path' => $att->file_path,
                    'mime_type' => $att->mime_type,
                    'size'      => $att->size,
                    // Public URL
                    'url'       => route('attachments.download', $att),
                ];
            }),
        ];
    }
}
