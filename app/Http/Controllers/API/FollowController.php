<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Follow;
use App\Models\User;
use Illuminate\Http\Request;


class FollowController extends ResponseController
{

    public function follow(Request $request, $username)
    {
        $user = auth()->user();
        $followedUser = User::where('username', $username)->first();

        if (!$followedUser) {
            return $this->sendResponse([], 'User not found.');
        }

        // Check if the user is not already following the target user
        if (!$user->isFollowing($followedUser)) {
            // Create a new follow relationship
            $follow = new Follow();
            $follow->follower_id = $user->id;
            $follow->followed_id = $followedUser->id;
            $follow->save();

            return $this->sendResponse([], 'You are now following ' . $followedUser->name);
        }

        return $this->sendResponse([], 'You are already following ' . $followedUser->name);
    }

    public function unfollow(Request $request, $username)
    {
        $user = auth()->user();
        $followedUser = User::where('username', $username)->first();

        if (!$followedUser) {
            return $this->sendResponse([], 'User not found.');
        }

        // Check if the user is following the target user
        $follow = Follow::where('follower_id', $user->id)
            ->where('followed_id', $followedUser->id)
            ->first();

        if ($follow) {
            // If a follow relationship exists, delete it
            $follow->delete();
            return $this->sendResponse([], 'You are now unfollowed to ' . $followedUser->name);
        }

        return $this->sendResponse([], 'You are already unfollowed to ' . $followedUser->name);
    }
}
