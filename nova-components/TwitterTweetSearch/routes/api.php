<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use Darkcoderse\TwitterTweetSearch\Http\Controllers\TweetController;
/*
|--------------------------------------------------------------------------
| Tool API Routes
|--------------------------------------------------------------------------
|
| Here is where you may register API routes for your tool. These routes
| are loaded by the ServiceProvider of your tool. They are protected
| by your tool's "Authorize" middleware by default. Now, go build!
|
*/

Route::get('/get-list', [TweetController::class, 'index']);
Route::post('/create-poostock-tweet', [TweetController::class, 'createPoostockTweet']);
Route::post('/fetch-tweets', [TweetController::class, 'fetchTweets']);
Route::post('/get-tweet-detail', [TweetController::class, 'getTweetDetail']);
Route::get('test-gpt', [TweetController::class, 'analyzeTweet']);

// Route::get('/', function (Request $request) {
//     //
// });
