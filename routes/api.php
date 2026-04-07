<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CommentController;
use App\Http\Controllers\API\FollowController;
use App\Http\Controllers\API\GeneralController;
use App\Http\Controllers\API\JobController;
use App\Http\Controllers\API\LikeController;
use App\Http\Controllers\API\NotificationController;
use App\Http\Controllers\API\PostController;
use App\Http\Controllers\API\LinkPreviewController;
use App\Http\Resources\UserProfileResource;
use App\Mail\WelcomeEmailMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/



// Just for testng purpose
Route::get('/send-mail', function(){
    // return view('mail.feedback-email');
    dd(Mail::to('myns.unique@gmail.com')->send(new WelcomeEmailMail()));
});
// just for APIs testing purpose. we'll remove that later on
Route::get('/generate-token', [AuthController::class, 'generateTokenForUser']);


//Register API
Route::post('register', [AuthController::class, 'register']);
//Login API
Route::post('login', [AuthController::class, 'login']);
//Forgot Password API
Route::post('password/forgot', [AuthController::class, 'forgotPassword']);

//Jobs

Route::get('queue-gainers-losers-image', [JobController::class, 'queueGenerateGainersLosersImage']);

//Get All posts
Route::get('get-posts', [PostController::class, 'index']);

Route::get('get-badge-list', [GeneralController::class, 'badgeList']);

Route::get('get-instruments-list', [GeneralController::class, 'instrumentList']);

Route::get('get-trending-mood-list', [GeneralController::class, 'trendingMoodList']);

Route::get('get-sewers-list', [GeneralController::class, 'sewerByName']);

Route::get('get-users-list', [AuthController::class, 'getUsersListByUsername']);

Route::get('profile/{username}', [GeneralController::class, 'userDetail']);

Route::get('/get-meta', [GeneralController::class, 'getMeta']);

Route::get('/popular-instruments', [GeneralController::class, 'getPopularInstruments']);

Route::get('/instrument/{symbol}', [GeneralController::class, 'getInstrumentDetails']);

Route::get('/get-filtered-instruments', [GeneralController::class, 'filterInstrumentsByType']);



//These are for all guest users
Route::prefix('posts')->group(function () {
    Route::get('list', [PostController::class, 'index']);
    Route::get('find/{post}', [PostController::class, 'show']);
    //Get Post Comments
    Route::get('comments/{postID}', [CommentController::class, 'getCommentsByPost']);
});

Route::get('link-preview', [LinkPreviewController::class, 'preview']);

Route::get('sewer/{sewer}', [GeneralController::class, 'sewerDetail']);

Route::group(['middleware' => ['auth:sanctum']], function () {

    //These are for authenticated users
    Route::prefix('posts-auth')->group(function () {
        Route::get('list', [PostController::class, 'index']);
        //Get Post Comments
        Route::get('comments/{postID}', [CommentController::class, 'getCommentsByPost']);

        Route::get('find/{post}', [PostController::class, 'show']);
    });

    Route::post('/posts/{postID}/hide', [PostController::class, 'hidePost']);
    Route::post('/posts/{postId}/report', [PostController::class, 'reportPost']);



    Route::get('auth/profile/{username}', [GeneralController::class, 'userDetail']);

    Route::post('/follow/{username}', [FollowController::class, 'follow']);

    Route::delete('/unfollow/{username}', [FollowController::class, 'unfollow']);

    Route::get('/user', function (Request $request) {
        return new UserProfileResource($request->user());
    });

    Route::post('user/update', [AuthController::class, 'updateProfile']);

    Route::get('/instrument-auth/{symbol}', [GeneralController::class, 'getInstrumentDetails']);
    Route::post('/join-instrument/{instrumentSymbol}', [GeneralController::class, 'joinInstrument']);

    //Get & Update User notification Preferences
    Route::get('user/notification-preferences', [AuthController::class, 'getNotificationPreferences']);
    Route::post('user/notification-preferences/update', [AuthController::class, 'updateNotificationPreferences']);

    // Retrieve notifications for the authenticated user
    Route::get('notifications/latest', [NotificationController::class, 'latest']);
    Route::get('notifications', [NotificationController::class, 'index']);

    // View a specific notification and mark it as read
    Route::get('notifications/{notification}', [NotificationController::class, 'show']);

    // Mark a specific notification as read
    Route::put('notifications/{notification}/mark-as-read', [NotificationController::class, 'markAsRead']);

    // Mark all unread notifications as read
    Route::put('notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead']);

    // Delete a specific notification
    Route::delete('notifications/{notification}', [NotificationController::class, 'destroy']);

    // Delete all notifications for the authenticated user
    Route::delete('notifications/delete/all', [NotificationController::class, 'destroyAll']);

    // Posts
    Route::resource('posts', PostController::class);

    // Create a new top-level comment on a post
    Route::post('posts/{post}/comments', [CommentController::class, 'store']);
    // Create a reply to an existing comment
    Route::post('comments/replies/{post}/{comment}', [CommentController::class, 'store']);

    Route::post('comment/update/{comment}', [CommentController::class, 'update']);

    Route::delete('comment/delete/{comment}', [CommentController::class, 'destroy']);

    Route::post('posts/{post}/like', [LikeController::class, 'likePost']);

    Route::post('comments/{comment}/like', [LikeController::class, 'likeComment']);

    Route::delete('user/delete', [AuthController::class, 'deleteUser']);

    Route::post('change-password', [AuthController::class, 'changePassword']);
});
