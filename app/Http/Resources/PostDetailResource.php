<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class PostDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = Auth::user(); // Get the currently authenticated user

        return [
            'id' => $this->id,
            'parent' => $this->parentPost ? new PostDetailResource($this->parentPost) : null,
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
            'is_user_post' => $user ? ($user->id == $this->user->id ? true : false) : false,
            'user' => $this->whenLoaded('user') ? new UserResource($this->whenLoaded('user') ?? null) : null,
            'instruments' => InstrumentResource::collection($this->instruments ?? []),
            'sewers' => SewerResource::collection($this->sewers ?? []),
            'tagged_users' => UserResource::collection($this->taggedUsers ?? []),
            'badge' => new BadgeResource($this->badge ?? null),
            'followingCount' => $this->user->followingCount() ?? 0,
            'followersCount' => $this->user->followersCount() ?? 0,
            'isFollowed' => $user ? $user->isFollowing($this->user) : 0,
            //For All Childs
            // 'child_posts' => $this->whenLoaded('childPosts') ? PostDetailResource::collection($this->childPosts) : [],
            //Only one level childs
            'child_posts' => $this->whenLoaded('childPosts')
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
