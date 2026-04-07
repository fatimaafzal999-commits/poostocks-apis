<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function taggedUsers()
    {
        return $this->belongsToMany(User::class, 'post_user');
    }

    public function instruments()
    {
        return $this->belongsToMany(Instrument::class, 'instrument_post')->withPivot('badge_id');
    }

    public function badge()
    {
        return $this->belongsTo(Badge::class);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function likes()
    {
        return $this->morphMany(Like::class, 'likable');
    }

    public function notifications()
    {
        return $this->morphMany(Notification::class, 'notifiable');
    }

    public function sewers()
    {
        return $this->belongsToMany(Sewer::class, 'post_sewer');
    }

    public function images()
    {
        return $this->hasMany(PostImage::class);
    }

    public function childPosts()
    {
        return $this->hasMany(Post::class, 'parent_post_id', 'id')
            ->orderBy('created_at', 'desc');;
    }

    public function reports()
    {
        return $this->hasMany(PostReport::class);
    }

    public function getAllParentPostsUsernames($options = ['tagged_users', 'parent_post_users', 'current_user', 'current_tagged_users'])
    {
        $allUsernames = collect(); // Create a collection to store all usernames
        $currentPost = $this; // Start with the child post

        if (in_array('current_user', $options)) {
            // Collect the `username` of the current child post's user
            $currentPostUsername = $currentPost->user->username ?? '';
            $allUsernames->push($currentPostUsername);
        }

        if (in_array('current_tagged_users', $options)) {
            // Collect the `username` of the current child post's user
            $taggedUsernames = $currentPost->taggedUsers()->pluck('username')->toArray();
            $allUsernames = $allUsernames->concat($taggedUsernames);
        }

        while ($currentPost->parent_post_id) {
            $parentPost = Post::find($currentPost->parent_post_id);

            if (!$parentPost) {
                // Handle the case where the parent post is not found (optional)
                break;
            }

            if (in_array('parent_post_users', $options)) {
                // Collect the `username` of the author (user) of the parent post
                $authorUsername = $parentPost->user->username;
                $allUsernames->push($authorUsername);
            }

            if (in_array('tagged_users', $options)) {
                // Collect the `username` values of tagged users from the parent post
                $taggedUsernames = $parentPost->taggedUsers()->pluck('username')->toArray();
                $allUsernames = $allUsernames->concat($taggedUsernames);
            }

            $currentPost = $parentPost;
        }

        return $allUsernames->unique()->toArray(); // Remove duplicates and convert to an array
    }

    public function scopeNotHiddenForUser($query, $user)
    {
        return $query->whereNotIn('id', $user->hiddenPosts->pluck('id')->toArray());
    }

    public function getTotalChainPostsCount()
    {
        $childPostsCount = $this->childPosts->count();
        foreach ($this->childPosts as $childPost) {
            $childPostsCount += $childPost->getTotalChainPostsCount();
        }

        return $childPostsCount;
    }

    //This custom relationship counts all comments (including replies) associated with the post and loads the reply count for each comment.
    public function totalCommentsCount()
    {
        $count = $this->comments->count();

        foreach ($this->comments as $comment) {
            $count += $comment->totalCommentsCount();
        }

        return $count;
    }

    public function instrumentPosts()
    {
        return $this->hasMany(InstrumentPost::class, 'post_id');
    }

    public function parentPost()
    {
        return $this->belongsTo(Post::class, 'parent_post_id');
    }
}
