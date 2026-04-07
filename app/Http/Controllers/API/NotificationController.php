<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Models\Notification;
use App\Http\Resources\NotificationResource;

class NotificationController extends ResponseController
{
    public function index()
    {
        // Retrieve notifications for the authenticated user
        $user = auth()->user();

        $notifications = $user->notifications()
            ->orderByDesc('created_at')
            ->paginate(10);

        $pagination = [
            'total' => $notifications->total(),
            'per_page' => $notifications->perPage(),
            'current_page' => $notifications->currentPage(),
            'last_page' => $notifications->lastPage(),
            'next_page_url' => $notifications->nextPageUrl(),
            'prev_page_url' => $notifications->previousPageUrl(),
        ];

        $notificationsCollection = NotificationResource::collection($notifications);

        return $this->sendResponse(['notifications' => $notificationsCollection, 'pagination' => $pagination], 'Notifications successfully retrieved!');
    }


    public function latest()
    {
        // Retrieve notifications for the authenticated user
        $user = auth()->user();

        $notifications = $user->notifications()->whereNull('read_at')->count();

        return $this->sendResponse(['count' => $notifications], 'Latest notifications successfully retrieved!');
    }

    public function show($notification)
    {
        $notification = Notification::find($notification);
        if(is_null($notification)){
            return $this->sendError('Notification not found.', []);
        }
        // Mark the notification as read when viewing it
        $notification->update(['read_at' => now()]);

        return $this->sendResponse(new NotificationResource($notification), 'Notification retrieved successfully');
    }

    public function markAsRead($notification)
    {
        $notification = Notification::find($notification);
        if(is_null($notification)){
            return $this->sendError('Notification not found.', []);
        }

        // Mark the notification as read
        $notification->update(['read_at' => now()]);

        return $this->sendResponse(null, 'Notification marked as read successfully');
    }

    public function markAllAsRead()
    {
        // Mark all unread notifications as read for the authenticated user
        $user = auth()->user();
        $user->notifications()->update(['read_at' => now()]);

        return $this->sendResponse(null, 'All notifications marked as read successfully');
    }

    public function destroy($notification)
    {
        $notification = Notification::find($notification);
        if(is_null($notification)){
            return $this->sendError('Notification not found.', []);
        }
        // Delete a specific notification
        $notification->delete();

        return $this->sendResponse(null, 'Notification deleted successfully');
    }

    public function destroyAll()
    {
        // Delete all notifications for the authenticated user
        $user = auth()->user();
        $user->notifications()->delete();

        return $this->sendResponse([null], 'All notifications deleted successfully');
    }
}
