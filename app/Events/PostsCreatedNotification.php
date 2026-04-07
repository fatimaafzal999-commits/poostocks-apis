<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PostsCreatedNotification implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $post;
    public function __construct($post = null){
        $this->post = $post;
    }

    public function broadcastOn()
    {
        // Specify a channel where the event will be broadcasted.
        return new Channel('Posts');
    }

    public function broadcastAs()
    {
        // Define the event name.
        return 'post.created';
    }
}
