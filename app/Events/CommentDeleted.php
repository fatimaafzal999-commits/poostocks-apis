<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CommentDeleted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $comment;
    public $postId;

    public function __construct($comment, $postId = null)
    {
        $this->comment = $comment;
        $this->postId = $postId;
    }

    public function broadcastOn()
    {
        // Specify a channel where the event will be broadcasted.
        return new Channel('comments');
    }

    public function broadcastAs()
    {
        // Define the event name.
        return 'comment.created';
    }
}
