<?php

namespace App\Http\Resources;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = Auth::user(); // Get the currently authenticated user
        $is_user_post = false;

        if ($user && $this->user && $user->id == $this->user->id) {
            $is_user_post = true;
        }

        return [
            'id' => $this->id,
            'title' => $this->title,
            'uid' => $this->uid,
            'description' => $this->description,
            'images' => PostImageResource::collection($this->images ?? []),
            'gif_url' => $this->gif_url,
            'created_at' => $this->customFormatCreatedAt() ?? '',
            'updated_at' => $this->customFormatUpdatedAt() ?? '',
            'is_liked' => $user ? $this->isLikedByUser($user) : false, // Check if the user has liked the post
            'total_likes' => $this->likes->count(), // Get the total number of likes
            // 'total_comments' => $this->totalCommentsCount(),
            'total_comments' => $this->getTotalChainPostsCount(),
            'reply_to' => $this->getAllParentPostsUsernames(['tagged_users', 'parent_post_users', 'current_user','current_tagged_users']),
            'is_user_post' => $is_user_post,
            'user' => $this->whenLoaded('user') ? new UserResource($this->whenLoaded('user') ?? null) : null,
            'instruments' => InstrumentResource::collection($this->instruments ?? []),
            'sewers' => SewerResource::collection($this->sewers ?? []),
            'tagged_users' => UserResource::collection($this->taggedUsers ?? []),
            'badge' => new BadgeResource($this->badge ?? null),
            'parent_post' => !is_null($this->parent_post_id) ? (Post::find($this->parent_post_id)->uid ?? null) : null,
            'child_posts' => $this->whenLoaded('childPosts') && $this->parent_post_id === null
            ? ($user !== null
                ? PostResource::collection($this->childPosts()->notHiddenForUser($user)->get())
                : PostResource::collection($this->childPosts)
            )
            : [],
            // 'comments' => $this->whenLoaded('comments') ? CommentResource::collection($this->whenLoaded('comments')->sortByDesc('created_at')) : [],
        ];
    }

    private function isLikedByUser($user)
    {
        if (!$user) {
            return false; // If the user is not authenticated, they can't have liked the post
        }

        return $this->likes->where('user_id', $user->id)->isNotEmpty();
    }
}
