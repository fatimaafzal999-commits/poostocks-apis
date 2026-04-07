<?php

namespace App\Http\Controllers\API;

use App\Events\NotificationUpdated;
use App\Events\PostsCreatedNotification;
use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Http\Resources\PostDetailResource;
use App\Http\Resources\PostResource;
use App\Models\Instrument;
use App\Models\Post;
use App\Models\PostReport;
use App\Models\Sewer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Hashids\Hashids;


class PostController extends ResponseController
{
    public function index()
    {
        // Get the logged-in user if available
        $user = Auth::user();

        // Query to get posts excluding the hidden ones for the user (if logged in)
        $postsQuery = Post::where(function ($query) {
            $query->whereNotNull('uid')->where('uid', '!=', '');
        });

        if (request()->get('sewer')) {
            $postsQuery = $postsQuery->with('sewers')->whereHas('sewers', function ($query) {
                $query->where('name', request()->get('sewer'));
            });
        }

        $postsQuery = $postsQuery->whereHas('user') // Check if the post has an associated user
            ->whereNull('parent_post_id') // Retrieve only parent posts (those with no parent)
            ->with(['user'])
            ->orderByDesc('created_at');

        // Exclude hidden posts only for logged-in users
        if ($user) {
            $postsQuery->whereNotIn('id', $user->hiddenPosts->pluck('id')->toArray());
        }

        // Paginate the results
        $posts = $postsQuery->paginate(10);

        $pagination = [
            'total' => $posts->total(),
            'per_page' => $posts->perPage(),
            'current_page' => $posts->currentPage(),
            'last_page' => $posts->lastPage(),
            'next_page_url' => $posts->nextPageUrl(),
            'prev_page_url' => $posts->previousPageUrl(),
        ];

        $postsCollection = PostResource::collection($posts);

        return $this->sendResponse(['posts' => $postsCollection, 'pagination' => $pagination], 'Posts successfully retrieved!');
    }


    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'description' => 'required',
                'instruments' => 'nullable|string',
                'sewers' => 'nullable|string',
                'users' => 'nullable|string',
                'parent_post_id' => 'nullable|exists:posts,uid',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), []);
            };

            $user = Auth::user();

            $data = $request->only('title', 'gif_url');

            // $data['description'] = json_decode(json_decode($request->input('description')));
            $response = $this->findAndAddTextAndInstrumentToJson(json_decode($request->input('description')));
            $data['description'] = $response['description'];


            $hashids = new Hashids();
            $data['uid'] = $hashids->encodeHex(uniqid());

            // Determine the parent_post_id
            $data['parent_post_id'] = $request->input('parent_post_id') ? Post::whereUid($request->input('parent_post_id'))->first()->id : null;

            $post = $user->posts()->create($data);

            // Save the images
            $this->saveImages($request, $post);

            // Parse and attach instruments
            // if ($request->has('instruments')) {
            $instrumentsData = json_decode($request->input('instruments'), true) ?? [];
            $instrumentsData = collect($instrumentsData)->merge(collect($response['instruments']))->unique();
            if (is_array($instrumentsData->toArray())) {
                if (count($instrumentsData) > 0) {
                    foreach ($instrumentsData as $instrumentData) {
                        $instrumentId = $instrumentData['instrument'] ?? null;
                        $badgeId = $instrumentData['badge_id'] ?? null;

                        // Attach the instrument if it exists and badge_id is nullable
                        if (Instrument::where('id', $instrumentId)->exists()) {
                            $post->instruments()->attach($instrumentId, ['badge_id' => $badgeId]);
                        }
                    }
                }
            }
            // }

            // Parse and handle sewer names
            if ($request->has('sewers')) {
                $sewerNames = json_decode(json_decode($request->input('sewers'), true));
                if (is_array($sewerNames)) {
                    foreach ($sewerNames as $sewerName) {
                        // Check if sewer with the name already exists, or create a new one
                        if (!empty($sewerName)) { // Ensure the name is not empty
                            $sewer = Sewer::firstOrCreate(['name' => $sewerName]);

                            // Attach the sewer to the post if not already attached
                            if (!$post->sewers->contains($sewer->id)) {
                                $post->sewers()->attach($sewer->id);
                            }
                        }
                    }
                }
            }

            // Parse and handle user tags
            if ($request->has('users')) {

                $usernames = json_decode(json_decode($request->input('users'), true));

                Log::info(is_array($usernames));

                if (is_array($usernames)) {
                    foreach ($usernames as $username) {
                        // Check if user exists
                        $userObj = User::where(['username' => $username])->first();

                        // Attach the tagged user to the post if not already attached and the user exists
                        if (!is_null($userObj)) {
                            $post->taggedUsers()->syncWithoutDetaching([$userObj->id]);
                        }

                        // // Creating a notification to the user
                        // if ($userObj && $userObj->id != $user->id && $userObj->notificationPreferences && $userObj->notificationPreferences->mentions == 1) {
                        //     $this->createNotification($userObj, null, $post->uid, 'mentioned you on post', $user->id);
                        // }
                    }
                }
            }

            //Creating Notifications to parent post users and parent post tagged users
            $postUsersList = $post->getAllParentPostsUsernames(['parent_post_users', 'current_user']);

            $postTaggedUsersList = $post->getAllParentPostsUsernames(['tagged_users', 'current_tagged_users']);

            $usernames = collect($postUsersList)->merge($postTaggedUsersList)->unique();


            // Sending Notifications
            if ($usernames->count() > 0) {
                foreach ($usernames as $username) {
                    $recipient = User::where('username', $username)->first();

                    if ($recipient && $recipient->id !== $user->id) {
                        $notificationMessage = 'replied on your post';

                        if (in_array($username, $postTaggedUsersList)) {
                            $notificationMessage = 'replied on a post that you have been mentioned on';
                            $notificationPreferences = $recipient->notificationPreferences;

                            if ($notificationPreferences && $notificationPreferences->mentions == 1) {
                                $this->createNotification($recipient, null, $post->uid, $notificationMessage, $user->id);
                            }
                        } else {
                            $notificationPreferences = $recipient->notificationPreferences;

                            if ($notificationPreferences && $notificationPreferences->replies_comments == 1) {
                                $this->createNotification($recipient, null, $post->uid, $notificationMessage, $user->id);
                            }
                        }
                    }
                }
            }

            $post = new PostResource($post);

            broadcast(new PostsCreatedNotification($post))->toOthers();

            return $this->sendResponse($post, 'Post created successfully');
        } catch (\Exception $e) {
            Log::error($e);
            return $this->sendError($e->getMessage(), []);
        }
    }

    private function findAndAddTextAndInstrumentToJson($descriptionJson)
    {
        $descriptionData = json_decode($descriptionJson, true);
        $instruments = [];
        $allInstruments = Instrument::select('id', 'symbol')->get();

        if (
            isset($descriptionData['root']['children'][0]['children'])
            && is_array($descriptionData['root']['children'][0]['children'])
        ) {
            $paragraph = &$descriptionData['root']['children'][0];

            foreach ($paragraph['children'] as &$segment) {
                if (isset($segment['type']) && $segment['type'] === 'text' && isset($segment['text'])) {
                    $text = $segment['text'];
                    $segments = preg_split('/(\$[0-9A-Za-zA-z]+)/', $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

                    $newChildren = [];

                    foreach ($segments as $key => $segment) {
                        // This is an instrument segment
                        if (strpos(trim($segment), "$") === 0) {

                            //finding stock if exist
                            $stock = $allInstruments->first(function ($item) use ($segment) {
                                $match = strtolower($item->symbol) == strtolower(ltrim($segment, '$'));
                                if ($match) {
                                    return $item;
                                }
                                return false;
                            });

                            //if found stock then make
                            if ($stock) {
                                $instrumentObject = [
                                    "detail" => 1,
                                    "format" => 0,
                                    "mode" => "segmented",
                                    "style" => "",
                                    "text" => '$' . strtoupper($stock->symbol),
                                    "type" => "instrument",
                                    "version" => 1,
                                    "instrumentName" => '$' . strtoupper($stock->symbol),
                                ];
                                $instruments[$key]['instrument'] = $stock->id;
                                $instruments[$key]['badge_id'] = null;
                            } else {
                                $instrumentObject = [
                                    "detail" => 1,
                                    "format" => 0,
                                    "mode" => "normal",
                                    "style" => "",
                                    "text" => $segment,
                                    "type" => "text",
                                    "version" => 1,
                                ];
                            }

                            $newChildren[] = $instrumentObject;
                        } else {
                            // This is a text segment
                            $textObject = [
                                "detail" => 1,
                                "format" => 0,
                                "mode" => "normal",
                                "style" => "",
                                "text" => $segment,
                                "type" => "text",
                                "version" => 1,
                            ];

                            $newChildren[] = $textObject;
                        }
                    }

                    // Replace the original 'text' object with 'text' and 'instrument' objects
                    $segmentIndex = array_search($segment, $paragraph['children']);
                    array_splice($paragraph['children'], $segmentIndex, 1, $newChildren);
                }
            }
        }

        // Encode the updated JSON
        $response['description'] = json_encode($descriptionData);
        $response['instruments'] = $instruments;
        return $response;
    }

    public function show(Request $request, $postUID)
    {
        try {
            $post = Post::whereUid($postUID)->with(['user', 'childPosts'])->first();
            if (is_null($post)) {
                return $this->sendError('Post not found.', [], 404);
            }
            return $this->sendResponse(new PostDetailResource($post), 'Post successfully retrieved.');
        } catch (\Exception $e) {
            Log::error($e);
            return $this->sendError($e->getMessage(), []);
        }
    }

    public function update(Request $request, $postUID)
    {
        $post = Post::whereUid($postUID)->first();
        if (is_null($post)) {
            return $this->sendError('Post not found.', []);
        }

        try {
            $validator = Validator::make($request->all(), [
                'description' => 'required',
                'instruments' => 'nullable|string',
                'sewers' => 'nullable|string',
                'users' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), []);
            }

            $user = Auth::user();

            $data = $request->only('title', 'gif_url');

            $description = $request->input('description');
            if (!is_string($description)) {
                $data['description'] = $description;
            } else {
                $data['description'] = json_decode($description, true);
            }

            // $response = $this->findAndAddTextAndInstrumentToJson($request->input('description'));
            // $data['description'] = $response['description'];

            // Update post attributes
            $user->posts()->whereId($post->id)->update($data);

            // Save the images
            $this->saveImages($request, $post);

            // Handle removed images
            if ($request->has('removed_images')) {
                $removedImages = json_decode($request->input('removed_images'), true);

                if (is_array($removedImages) && !empty($removedImages)) {
                    foreach ($removedImages as $removedImage) {
                        // Extract the path from the full URL
                        // $pathInStorage = str_replace(url('/storage/'), '', $removedImage);

                        // Delete the image from storage
                        Storage::delete($removedImage);

                        // split removedImage and get the path
                        $pathInStorage = explode('storage/', $removedImage)[1];

                        Log::info($pathInStorage);

                        // Remove the image entry from the database
                        $post->images()->where('image', 'storage/' . $pathInStorage)->delete();
                    }
                }
            }


            // Parse and update instruments
            if ($request->has('instruments')) {
                $instrumentsData = json_decode($request->input('instruments'), true);

                if (is_array($instrumentsData)) {
                    // Remove old instrument associations
                    $post->instruments()->detach();

                    foreach ($instrumentsData as $instrumentData) {
                        $instrumentId = $instrumentData['instrument'];
                        $badgeId = $instrumentData['badge_id'] ?? null;

                        // Attach the instrument if it exists and badge_id is nullable
                        if (Instrument::where('id', $instrumentId)->exists()) {
                            $post->instruments()->attach($instrumentId, ['badge_id' => $badgeId]);
                        }
                    }
                }
            }

            // Parse and update sewer names
            if ($request->has('sewers')) {
                $sewerNames = json_decode(json_decode($request->input('sewers'), true));

                if (is_array($sewerNames)) {
                    // Remove old sewer associations
                    $post->sewers()->detach();

                    foreach ($sewerNames as $sewerName) {
                        // Check if sewer with the name already exists, or create a new one
                        $sewer = Sewer::firstOrCreate(['name' => $sewerName]);
                        $post->sewers()->attach($sewer->id);
                    }
                }
            }
            // Parse and update user tags
            if ($request->has('users')) {
                $usernames = json_decode($request->input('users'), true);

                if (is_array($usernames)) {
                    // Remove old user tag associations
                    $post->taggedUsers()->detach();

                    foreach ($usernames as $username) {
                        // Check if user exists
                        $userObj = User::where(['username' => $username])->first();
                        if (!is_null($userObj)) {
                            $post->taggedUsers()->attach($userObj->id);
                        }

                        // Creating a notification to the user
                        if ($userObj && $userObj->id != $user->id && $userObj->notificationPreferences->mentions == 1) {
                            $this->createNotification($userObj, null, $post->uid, 'mentioned you on post', $user->id);
                        }
                    }
                }
            }
            // Reload the updated post
            $post = $post->fresh();

            return $this->sendResponse(new PostResource($post), 'Post updated successfully');
        } catch (\Exception $e) {
            Log::error($e);
            return $this->sendError($e->getMessage(), []);
        }
    }

    public function destroy($postUID)
    {
        $post = Post::whereUid($postUID)->first();
        if (is_null($post)) {
            return $this->sendError('Post not found.', []);
        }


        try {
            $user = Auth::user();
            $post = $user->posts()->whereId($post->id)->first();
            $post->comments()->delete();
            $post->delete();


            return $this->sendResponse($post, 'Post deleted successfully');
        } catch (\Exception $e) {
            Log::error($e);
            return $this->sendError($e->getMessage(), []);
        }
    }

    private function createNotification($recipientUser, $comment = null, $postUid, $message, $actionBy)
    {
        $notification = $recipientUser->notifications()->make([
            'type' => 'post',
            'data' => [
                'comment_id' => $comment,
                'post_uid' => $postUid,
                'message' => $message,
                'action_by' => $actionBy,
            ],
        ]);

        $recipientUser->notifications()->save($notification);

        $notificationCollection = new NotificationResource($notification);

        broadcast(new NotificationUpdated((int) $recipientUser->id, $notificationCollection))->toOthers();
    }


    private function saveImages(Request $request, Post $post)
    {
        $imageData = [];
        $imageCount = 1;

        while ($request->hasFile('image' . $imageCount)) {
            $image = $request->file('image' . $imageCount);

            $filename = uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('posts', $filename, 'public');

            $imageData[] = ['image' => 'storage/posts/' . $filename];

            $imageCount++;
        }

        if (!empty($imageData)) {
            $post->images()->createMany($imageData);
        }
    }

    public function hidePost(Request $request, $postUID)
    {
        try {
            $user = auth()->user();
            $post = Post::whereUid($postUID)->first();

            if (is_null($post)) {
                return $this->sendError('Post not found.', []);
            }

            // Check if the post is already hidden for the user
            $isHidden = $user->hiddenPosts()->where('post_id', $post->id)->exists();

            if ($isHidden) {
                // If already hidden, unhide by detaching
                $user->hiddenPosts()->detach($post->id);
                $action = 'unhide';
            } else {
                // If not hidden, hide by attaching
                $user->hiddenPosts()->attach($post->id, ['hidden' => true]);
                $action = 'hide';
            }

            $post = Post::whereId($post->id)->with(['user', 'childPosts'])->first();

            return $this->sendResponse(new PostDetailResource($post), "Post $action successfully");
        } catch (\Exception $e) {
            Log::error($e);
            return $this->sendError($e->getMessage(), []);
        }
    }



    public function reportPost(Request $request, $postUID)
    {
        try {

            $validator = Validator::make($request->all(), [
                'status' => 'required',
                'comment' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), []);
            };

            // Find the post by its ID
            $post = Post::whereUid($postUID)->first();
            if (is_null($post)) {
                return $this->sendError('Post not found.', []);
            }

            $user = auth()->user();

            // Check if the user has already reported this post
            if ($user->postReports()->where('post_id', $post->id)->exists()) {
                return $this->sendResponse([], 'Your report was already submitted');
            }

            // Create a new PostReport instance
            $report = new PostReport([
                'status' => collect($request->get('status'))->implode(','),
                'comment' => $request->input('comment'),
                'post_id' => $post->id,
            ]);

            // Associate the report with the authenticated user and the reported post
            $user->postReports()->save($report);

            // Attach or update the user's hidden post
            $user->hiddenPosts()->sync([$post->id => ['hidden' => true]], false);

            return $this->sendResponse([], 'Your report was submitted');
        } catch (\Exception $e) {
            Log::error($e);
            return $this->sendError($e->getMessage(), []);
        }
    }
}
