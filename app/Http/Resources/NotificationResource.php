<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'data' => $this->data,
            'action_by' => new UserResource(User::find($this->data['action_by']) ?? null),
            'read_at' => $this->read_at,
            'created_at' => $this->customFormatCreatedAt() ?? '',
        ];
    }
}
