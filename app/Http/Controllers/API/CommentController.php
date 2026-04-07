<?php

namespace App\Http\Controllers\API;

use App\Events\NotificationUpdated;
use App\Events\PostUpdated;
use App\Models\Comment;
use App\Http\Resources\CommentResource;
use App\Models\Post;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

use function Pest\Laravel\post;

class CommentController extends ResponseController
{

    public function getCommentsByUser($userId)
    {
        try {
            $user = Auth::user();

            // Check if the currently authenticated user is trying to retrieve their own comments
            if ($user->id != $userId) {
                return $this->sendError('Unauthorized', []);
            }

            $comments = Comment::where('user_id', $userId)->get();

            return $this->sendResponse(CommentResource::collection($comments), 'Comments by user retrieved successfully');
        } catch (Exception $e) {
            Log::error($e);
            return $this->sendError($e->getMessage(), []);
        }
    }

    public function getCommentsByPost($postUID)
    {
        try {
            $post = Post::whereUid($postUID)->first();

            if (is_null($post)) {
                return $this->sendError('Post not found.', []);
            }

            $comments = $post->comments()->orderByDesc('created_at')->get();

            return $this->sendResponse(CommentResource::collection($comments), 'Comments for post retrieved successfully');
        } catch (Exception $e) {
            Log::error($e);
            return $this->sendError($e->getMessage(), []);
        }
    }

    public function store(Request $request, $post = 0, $comment = null)
    {
        try {
            $validator = Validator::make($request->all(), [
                'content' => 'required|string',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), []);
            }

            $user = Auth::user();
            $data = $request->only('content');
            $recipientPostUser = null;
            $recipientCommentUser = null;

            if ($post != 0) {
                $recipientPost = Post::whereUid($post)->first();

                if (is_null($recipientPost)) {
                    return $this->sendError('Post not found.', []);
                }

                if ($recipientPost) {
                    $recipientPostUser = User::find($recipientPost->user_id);
                }

                $commentable_id = $recipientPost->id;
                $commentable_type = 'App\Models\Post';
                $message = 'commented on your post';
            } elseif ($comment) {
                $parentComment = Comment::find($comment);

                if (!$parentComment) {
                    return $this->sendError('Parent comment not found', [], 200);
                }

                // if ($parentComment->commentable_type === 'App\Models\Post') {
                //     return $this->sendError('Parent comment cannot have replies', [], 200);
                // }

                $recipientPost = Post::find($this->getPostIdFromComment($comment)) ?? null;

                if ($recipientPost) {
                    $recipientPostUser = User::find($recipientPost->user_id);
                }

                $recipientCommentUser = User::find($parentComment->user_id);

                $commentable_id = $parentComment->id;
                $commentable_type = 'App\Models\Comment';
                $message = 'replied to your comment';
            } else {
                return $this->sendError('Invalid route parameters', [], 200);
            }

            $comment = Comment::create([
                'content' => $data['content'],
                'user_id' => $user->id,
                'commentable_id' => $commentable_id,
                'commentable_type' => $commentable_type,
            ]);

            $post_id = ($commentable_type === 'App\Models\Post') ? $commentable_id : $this->getPostIdFromComment($commentable_id);

            if ($recipientPostUser && $recipientPostUser->id != $user->id && $recipientPostUser->notificationPreferences->activity_chat_posts == 1) {
                $this->createNotification($recipientPostUser, $comment, $recipientPost->uid, 'commented on your post', $user->id);
            }

            if ($recipientCommentUser && $recipientCommentUser->id != $user->id && $recipientCommentUser->notificationPreferences->replies_comments == 1) {
                $this->createNotification($recipientCommentUser, $comment, $recipientPost->uid, 'replied on your comment', $user->id);
            }

            broadcast(new PostUpdated((int) $post_id))->toOthers();

            return $this->sendResponse(new CommentResource($comment), 'Comment created successfully');
        } catch (\Exception $e) {
            Log::error($e);
            return $this->sendError($e->getMessage(), []);
        }
    }

    private function createNotification($recipientUser, $comment, $postUid, $message, $actionBy)
    {
        $recipientUser->notifications()->create([
            'type' => 'comment',
            'data' => [
                'comment_id' => $comment->id,
                'post_uid' => $postUid,
                'message' => $message,
                'action_by' => $actionBy,
            ],
        ]);

        broadcast(new NotificationUpdated((int) $recipientUser->id))->toOthers();
    }



    public function update(Request $request, Comment $comment)
    {
        try {
            $validator = Validator::make($request->all(), [
                'content' => 'required|string',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), []);
            }

            $user = Auth::user();

            if ($user->id !== $comment->user_id) {
                return $this->sendError('You do not have permission to update this comment', []);
            }

            $comment->update([
                'content' => $request->input('content'),
            ]);

            // Determine the post_id from the comment or its parent comment
            $post_id = $this->getPostIdFromComment($comment->id);

            broadcast(new PostUpdated($post_id))->toOthers();

            return $this->sendResponse(new CommentResource($comment), 'Comment updated successfully');
        } catch (Exception $e) {
            Log::error($e);
            return $this->sendError($e->getMessage(), []);
        }
    }

    public function destroy(Comment $comment)
    {
        try {
            $user = Auth::user();

            $post_id = $this->getPostIdFromComment($comment->id);

            if ($user->id !== $comment->user_id) {
                return $this->sendError('You do not have permission to delete this comment', []);
            }

            // Determine the post_id from the comment or its parent comment

            broadcast(new PostUpdated($post_id))->toOthers();

            $comment->delete();

            return $this->sendResponse(null, 'Comment deleted successfully');
        } catch (Exception $e) {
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
