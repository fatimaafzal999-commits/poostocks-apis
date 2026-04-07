<?php

use Illuminate\Support\Facades\Route;
use Laravel\Nova\Http\Requests\NovaRequest;

use Atymic\Twitter\Twitter as TwitterContract;
// use Illuminate\Http\JsonResponse;
// use Twitter;

/*
|--------------------------------------------------------------------------
| Tool Routes
|--------------------------------------------------------------------------
|
| Here is where you may register Inertia routes for your tool. These are
| loaded by the ServiceProvider of the tool. The routes are protected
| by your tool's "Authorize" middleware by default. Now - go build!
|
*/

Route::get('/', function (NovaRequest $request) {

    // $params = [
    //     'place.fields' => 'country,name',
    //     'tweet.fields' => 'author_id',
    //     'expansions' => 'author_id',
    //     TwitterContract::KEY_RESPONSE_FORMAT => TwitterContract::RESPONSE_FORMAT_JSON,
    // ];

    // $tweets = Twitter::forApiV2()->searchRecent('nasa', $params);
    // dd($tweets);

    return inertia('TwitterTweetSearch');
});
