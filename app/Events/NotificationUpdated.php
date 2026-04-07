<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotificationUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $notification;
    public $userID;

    public function __construct($userID = null, $notification = null)
    {
        $this->userID = $userID;
        $this->notification = $notification;
    }

    public function broadcastOn()
    {
        // Specify a channel where the event will be broadcasted.
        return new Channel('notifications');
    }

    public function broadcastAs()
    {
        // Define the event name.
        return 'notification.updated';
    }
}
