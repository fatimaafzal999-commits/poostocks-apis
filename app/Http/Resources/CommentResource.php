<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        $user = Auth::user(); // Get the currently authenticated user

        return [
            'id' => $this->id,
            'content' => $this->content,
            'user' => new UserResource($this->user),
            'created_at' => $this->customFormatCreatedAt() ?? '',
            'updated_at' => $this->customFormatUpdatedAt() ?? '',
            'replies' => CommentResource::collection($this->replies()->orderBy('created_at', 'desc')->get()),
            'is_user_comment' => $user ? ($user->id == $this->user->id ? true : false) : false,
            'is_liked' => $user ? $this->isLikedByUser($user) : false, // Check if the user has liked the comment
            'total_likes' => $this->likes->count(), // Get the total number of likes
            'total_comments' => $this->totalCommentsCount(),
        ];
    }

    private function isLikedByUser($user)
    {
        if (!$user) {
            return false; // If the user is not authenticated, they can't have liked the comment
        }

        return $this->likes->where('user_id', $user->id)->isNotEmpty();
    }
}
