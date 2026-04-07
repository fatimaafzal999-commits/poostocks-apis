<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PostUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $postId;

    public function __construct($postId = null)
    {
        $this->postId = $postId;
    }

    public function broadcastOn()
    {
        // Specify a channel where the event will be broadcasted.
        return new Channel('posts');
    }

    public function broadcastAs()
    {
        // Define the event name.
        return 'post.updated';
    }
}
