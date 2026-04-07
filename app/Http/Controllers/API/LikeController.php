<?php

namespace App\Http\Controllers\API;

use App\Events\NotificationUpdated;
use App\Events\PostUpdated;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Like;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LikeController extends ResponseController
{
    public function likePost($postUID)
    {

        $post = Post::whereUid($postUID)->first();
        if (is_null($post)) {
            return $this->sendError('Post not found.', []);
        }

        $post_id = $post->id;

        try {
            $user = Auth::user();
            $like = $user->likes()->where('likable_id', $post_id)->where('likable_type', get_class($post))->first();

            if ($like) {
                // User already liked the post, so unlike it
                $like->delete();

                broadcast(new PostUpdated($post_id))->toOthers();

                return $this->sendResponse([], 'Unliked');
            } else {
                // User didn't like the post, so like it
                $like = new Like();
                $like->user_id = $user->id;
                $post->likes()->save($like);

                //Getting the recipient User
                $recipientUser = User::find($post->user_id);

                if ($recipientUser && $recipientUser->id != $user->id && $recipientUser->notificationPreferences->upvotes_posts == 1) {
                    // Create a notification for the recipient user
                    $recipientUser->notifications()->create([
                        'type' => 'like',
                        'data' => [
                            'comment_id' => null,
                            'post_uid' => $postUID,
                            'message' => "liked your post",
                            'action_by' => $user->id
                        ],
                    ]);

                    // Trigger an event to notify the recipient user
                    broadcast(new NotificationUpdated((int) $recipientUser->id))->toOthers();
                }

                broadcast(new PostUpdated($post_id))->toOthers();

                return $this->sendResponse([], 'Liked');
            }
        } catch (\Exception $e) {
            Log::error($e);
            return $this->sendError($e->getMessage(), []);
        }
    }

    public function likeComment(Comment $comment)
    {

        $comment_id = $comment->id;

        $post_id = $this->getPostIdFromComment($comment_id);

        try {
            $user = Auth::user();
            $like = $user->likes()->where('likable_id', $comment_id)->where('likable_type', get_class($comment))->first();

            if ($like) {
                // User already liked the comment, so unlike it
                $like->delete();

                broadcast(new PostUpdated($post_id))->toOthers();

                return $this->sendResponse([], 'Unliked');
            } else {
                // User didn't like the comment, so like it
                $like = new Like();
                $like->user_id = $user->id;
                $comment->likes()->save($like);

                //Getting post object
                $post = Post::find($post_id);
                $comment = Comment::find($comment_id);
                //Getting the recipient User
                $recipientUser = User::find($comment->user_id);

                if ($recipientUser && $recipientUser->id != $user->id && $recipientUser->notificationPreferences->upvotes_comments == 1) {
                    // Create a notification for the recipient user
                    $recipientUser->notifications()->create([
                        'type' => 'like',
                        'data' => [
                            'comment_id' => $comment_id,
                            'post_uid' => $post->uid,
                            'message' => "liked your comment",
                            'action_by' => $user->id
                        ],
                    ]);

                    // Trigger an event to notify the recipient user
                    broadcast(new NotificationUpdated((int) $recipientUser->id))->toOthers();
                }


                broadcast(new PostUpdated($post_id))->toOthers();

                return $this->sendResponse([], 'Liked');
            }
        } catch (\Exception $e) {
            Log::error($e);
            return $this->sendError($e->getMessage(), []);
        }
    }

    protected function getPostIdFromComment($commentId)
    {
        $comment = Comment::find($commentId);
        if (!$comment) {
            return null; // Comment not found
        }

        if ($comment->commentable_type === 'App\Models\Post') {
            return $comment->commentable_id; // It's a top-level comment on a post
        }

        // It's a reply, recursively find the parent comment's post_id
        return $this->getPostIdFromComment($comment->commentable_id);
    }
}
