<?php

namespace App\Http\Controllers\API;

use App\Http\Resources\UserProfileResource;
use App\Http\Resources\UserResource;
use App\Mail\ResetPasswordMail;
use App\Mail\ResetPasswordSuccessMail;
use App\Mail\UserCreatedMail;
use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Laravel\Socialite\Facades\Socialite;
use Tightenco\Ziggy\Ziggy;

class AuthController extends ResponseController
{


    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|string|max:255|unique:users,email,' . $user->id,
            'image' => 'nullable|image|max:10000',
        ]);

        // If validation fails, return an error response
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), [], 200);
        }

        $user->name = $request->filled('name') ? $request->input('name') : $user->name;
        if ($user->platform == 'app') {
            $user->email = $request->filled('email') ? $request->input('email') : $user->email;
        }
        $user->allow_follow = $request->filled('allow_follow') ? $request->input('allow_follow') : $user->allow_follow;
        $user->content_visibility = $request->filled('content_visibility') ? $request->input('content_visibility') : $user->content_visibility;
        $user->active_in_stock_visibility = $request->filled('active_in_stock_visibility') ? $request->input('active_in_stock_visibility') : $user->active_in_stock_visibility;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('uploads', $filename, 'public'); // This assumes you have configured a "public" disk in your filesystem.php

            // If you want to delete the old image if it exists, uncomment the following lines and make sure to update the $user->image property accordingly:
            if ($user->image && Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }

            $user->image = 'storage/uploads/' . $filename;
        }

        $user->save();

        return $this->sendResponse(new UserProfileResource($user), 'Record updated successfully.');
    }



    public function getUsersListByUsername(Request $request)
    {
        try {
            $users = User::select('name','username', 'image')->where('username', 'LIKE', '%' . urldecode($request->get('query')) . '%')->take(5)->get();

            return $this->sendResponse(UserResource::collection($users), 'Users list retreived.');
        } catch (\Exception $e) {
            Log::error($e);
            return $this->sendError($e->getMessage(), []);
        }
    }

    public function getNotificationPreferences(Request $request)
    {
        try {
            $user = Auth::user();

            return $this->sendResponse($user->notificationPreferences, 'Notification preferences retrieved successfully');
        } catch (\Exception $e) {
            Log::error($e);
            return $this->sendError($e->getMessage(), []);
        }
    }

    public function updateNotificationPreferences(Request $request)
    {
        try {
            $user = Auth::user();

            // Retrieve the user's existing notification preferences or create a new record if it doesn't exist
            $notificationPreferences = NotificationPreference::updateOrCreate(
                ['user_id' => $user->id],
                $request->only([
                    'mentions',
                    'upvotes_posts',
                    'upvotes_comments',
                    'replies_comments',
                    'activity_comments',
                    'activity_threads',
                    'activity_chat_posts',
                    'new_followers',
                    'posts_you_follow',
                ])
            );

            return $this->sendResponse([], 'Notification preferences updated successfully');
        } catch (\Exception $e) {
            Log::error($e);
            return $this->sendError($e->getMessage(), []);
        }
    }

    public function deleteUser()
    {
        $user = Auth::user();

        $user->delete();

        return $this->sendResponse([], 'User deleted successfully.');
    }

    public function changePassword(Request $request)
    {
        $user = Auth::user();

        // Define validation rules
        $validationRules = [
            'current_password' => 'required|string',
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/'
            ],
        ];

        // Custom validation error messages
        $customValidationMessages = [
            'password.regex' => 'Minimum 8 characters, at least one uppercase letter, one lowercase letter, one number, and one special character',
        ];

        // Perform validation
        $validator = Validator::make($request->all(), $validationRules, $customValidationMessages);

        // If validation fails, return an error response
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), [], 200);
        }

        // Check if the current password is correct
        if (!Hash::check($request->input('current_password'), $user->password)) {
            return $this->sendError('Current password is incorrect.', [], 200);
        }

        // Update the user's password
        $user->save();

        Mail::to($user->email)->send(new ResetPasswordSuccessMail($user));

        return $this->sendResponse([], 'Password changed successfully.');
    }

    public function getProfile()
    {
        $user = Auth::user();
        return $this->sendResponse(new UserProfileResource($user), 'Current Authenticated Profile!');
    }

    public function redirectToSocialProvider($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function handleSocialProviderCallback($provider)
    {
        try {
            $user = Socialite::driver($provider)->user();
            $existingUser = User::where('social_id', $user->id)->where('platform', $provider)->first();

            if ($existingUser) {
                $source = $existingUser->source;
                if ($existingUser->is_imported) {
                    $source = 'claimed';
                }

                $existingUser->update([
                    'email' => $user->email,
                    'remember_token' => $user->token,
                    'image' => $user->attributes['avatar_original'] ?? $user->avatar ?? '',
                    'source' => $source,
                ]);
                Auth::login($existingUser);
            } else {
                // If the user doesn't exist, create a new user record
                $newUser = new User();
                $newUser->name = $user->name;
                $newUser->username = $user->nickname ?? $user->name;
                $newUser->email = $user->email ?? null;
                $newUser->social_id = $user->id;
                $newUser->status = 1;
                $newUser->confirmed = 1;
                $newUser->image = $user->attributes['avatar_original'] ?? $user->avatar ?? '';
                $newUser->remember_token = $user->token;
                $newUser->platform = $provider;
                $newUser->source = 'socialite';
                $newUser->save();

                //Create notification preferences as default
                $newUser->notificationPreferences()->create([]);
                // Log in the newly created user
                Auth::login($newUser);
            }

            return redirect(env('FRONTEND_URL'));
        } catch (\Exception $e) {
            // Handle any exceptions that may occur during the process
            throw $e;
        }
    }

    // just for APIs testing purpose. we'll remove that later on
    public function generateTokenForUser()
    {
        $user = User::find(2); // Replace 1 with the actual user ID

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json(['token' => $token]);
    }
}
