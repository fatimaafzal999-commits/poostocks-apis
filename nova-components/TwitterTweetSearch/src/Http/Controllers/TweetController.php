<?php

namespace Darkcoderse\TwitterTweetSearch\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Instrument;
use App\Models\Badge;
use App\Models\Post;
use App\Models\Sewer;

use App\Http\Resources\BadgeResource;
use App\Http\Resources\PostResource;

use App\Events\PostsCreatedNotification;

use Hash;
use Hashids\Hashids;
use DB;
use Http;
use Log;

class TweetController extends Controller
{
    public function index()
    {
        $tweets = [
            [
                'author' => 'JohnDoe',
                'email' => 'jKw5x@example.com',
                'text' => 'Just discovered a new coding hack! 🚀 #programming #codinglife',
                'created_at' => '2022-01-15T08:30:00Z',
            ],
            [
                'author' => 'TechGeek',
                'email' => 'jKw5x1@example.com',
                'text' => 'Excited about the upcoming tech conference! Who else is attending? #TechEvent2022',
                'created_at' => '2022-02-05T15:45:00Z',
            ],
            [
                'author' => 'FoodieExplorer',
                'email' => 'jKw5x2@example.com',
                'text' => 'Tried a new recipe today, and it was a success! 🍲 #CookingAdventures #Foodie',
                'created_at' => '2022-03-20T18:10:00Z',
            ],
            [
                'author' => 'TravelDreamer',
                'email' => 'jKw5x3@example.com',
                'text' => 'Just booked a spontaneous trip! Where should I go next? ✈️ #TravelGoals',
                'created_at' => '2022-04-12T11:20:00Z',
            ],
            [
                'author' => 'GamingPro',
                'email' => 'jKw5x4@example.com',
                'text' => 'Finished the latest game release! 🎮 What game are you currently playing?',
                'created_at' => '2022-05-08T22:05:00Z',
            ],
            [
                'author' => 'FitnessFanatic',
                'email' => 'jKw5x5@example.com',
                'text' => 'Hit a new personal record at the gym today! 💪 #FitnessJourney',
                'created_at' => '2022-06-02T07:15:00Z',
            ],
            [
                'author' => 'BookWorm',
                'email' => 'jKw5x6@example.com',
                'text' => 'Started a new book series! Any book recommendations? 📚 #ReadingList',
                'created_at' => '2022-07-19T14:30:00Z',
            ],
            [
                'author' => 'DIYEnthusiast',
                'email' => 'jKw5x7@example.com',
                'text' => 'Completed a DIY project over the weekend! 🛠️ #DIYCrafts',
                'created_at' => '2022-08-11T16:40:00Z',
            ],
            [
                'author' => 'MovieBuff',
                'email' => 'jKw5x8@example.com',
                'text' => 'Watched an incredible movie last night! 🎬 Whats your all-time favorite film?',
                'created_at' => '2022-09-05T20:55:00Z',
            ],
            [
                'author' => 'MusicLover',
                'email' => 'jKw5x9@example.com',
                'text' => 'Discovered a new favorite song! 🎵 Whats currently on your playlist?',
                'created_at' => '2022-10-22T09:25:00Z',
            ],
        ];

        return response()->json($tweets, 200);
    }

    public function analyzeTweet($content = '')
    {
        $badges = Badge::all();
        $badges = $badges->implode('name', ', ');

        $client = new \GuzzleHttp\Client();
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            'Content-Type' => 'application/json',
        ])
        ->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                [
                    "role" => "user",
                    "content" => $content
                ],
                [
                    "role" => "user",
                    "content" => "I have sent you a tweet, I need stock ticker and its sentiment from above text in just json list"
                ],
                [
                    "role" => "user",
                    "content" => "select sentiment for each ticker from these {$badges}"
                ],
                [
                    "role" => "user",
                    "content" => "there should be no extra wrapper of array. it should be just array of ticker with in objects with ticker and sentiment, tickers should be the name of array."
                ],
                [
                    "role" => "user",
                    "content" => "the json should contain following keys: ticker, sentiment"
                ],
                [
                    "role" => "user",
                    "content" => 'anything start with $ might be stock ticker for example: $AAPL, $MSFT, $TSLA. '
                ],
            ]
        ]);

        if ($response->failed()) {
            Log::error($response->body());
            return '';
        }

        $res = $response->json();

        if (!isset($res['choices'][0]['message']['content'])) {
            Log::error($res);
            return '';
        }

        // $result = json_decode($res['choices'][0]['message']['content']);
        $result = $res['choices'][0]['message']['content'];

        return $result;
    }

    public function fetchTweets(Request $request)
    {
        $query = $request->get('query');

        try {
            $twitterScrapperApiHost = env('TWITTER_SCRAPE_API');
            $tweets = Http::get("{$twitterScrapperApiHost}/search-tweets", [
                'query' => $query,
                'limit' => 10,
            ])->json();

            return response()->json($tweets, 200);
        } catch (Exception $e) {
            return response()->json(['error' => 'Failed to fetch tweets'], 500);
        }
    }

    public function createPoostockTweet(Request $request)
    {
        $content = str_replace(["\r\n", "\n", "\r"], ' ', $request?->rawContent);
        $content = str_replace('&amp;', '&', $content);
        // dd($request->all());

        DB::beginTransaction();
        try {
            $username = $request?->user['username'];
            $image = $request?->user['profileImageUrl'];
            $customEmail = "{$username}@poostock.com";
            $user = User::where('social_id', $request?->user['id'])->orWhere('email', $customEmail)->first();
            if (is_null($user)) {
                $user = User::create([
                    'name' => $username,
                    'email' => $customEmail,
                    'password' => Hash::make(uniqid()),
                    'platform' => 'twitter',
                    'image' => $image,
                    'social_id' => $request?->user['id'],
                    'is_imported' => true,
                    'source' => 'imported',
                ]);
            }

            $response = $this->parseDescription($content);
            $description = $response['json'];
            $sewers = $response['hashtags'];

            $twitterId = $request?->id;
            $twitterTweetDate = $request?->date;
            $hashids = new Hashids();
            $uid = $hashids->encodeHex(uniqid());

            if ($user->posts()->where('twitter_id', $twitterId)->exists()) {
                return response()->json([
                    'message' => 'Tweet already exists'
                ], 401);
            }

            $post = $user->posts()->create([
                'uid' => $uid,
                'description' => $description,
                'twitter_id' => $twitterId,
                'twitter_tweeted_date' => $twitterTweetDate
            ]);

            if (count($request->moods) > 0) {
                foreach ($request->moods as $mood) {
                    $instrumentName = $mood['instrument'];
                    $instrumentName = strtoupper(substr($instrumentName, 1));
                    $instrument = Instrument::where('symbol', $instrumentName)->first();

                    if (!is_null($instrument)) {
                        $post->instruments()->attach(
                            $instrument->id,
                            [
                                'badge_id' => $mood['moodId']
                            ]
                        );
                    }
                }
            }

            if (count($sewers) > 0) {
                foreach ($sewers as $sewerName) {
                    if (!empty($sewerName)) {
                        $sewerName = substr($sewerName, 1);
                        $sewer = Sewer::firstOrCreate(['name' => $sewerName]);

                        if (!$post->sewers->contains($sewer->id)) {
                            $post->sewers()->attach($sewer->id);
                        }
                    }
                }
            }

            $photos = $request->media['photos'];
            $this->saveImages($photos, $post);
            $post = new PostResource($post);
            broadcast(new PostsCreatedNotification($post))->toOthers();

        } catch (\Throwable $th) {
            //throw $th;
            DB::rollBack();
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }

        DB::commit();
        return response()->json([
            'uid' => $uid,
            'message' => 'Tweet created successfully'
        ], 200);
    }

    private function saveImages($images, Post $post)
    {
        $imageData = [];
        $imageCount = 1;

        foreach ($images as $image) {
            $imageUrl = $image['url'];

            $filename = uniqid() . '.' . pathinfo($imageUrl, PATHINFO_EXTENSION);
            $imageData[] = ['image' => 'storage/posts/' . $filename];
            file_put_contents(public_path('storage/posts/' . $filename), file_get_contents($imageUrl));
        }

        if (!empty($imageData)) {
            $post->images()->createMany($imageData);
        }
    }

    public function parseDescription($description) {
        preg_match_all('/(\$[A-Za-z]+)/', $description, $matches);
        preg_match_all('/(#[A-Za-z]+)/', $description, $matchesHash);

        $stocks = $matches[0];
        $hashtags = $matchesHash[0];

        $segments = preg_split('/(\$[A-Za-z]+|#[A-Za-z]+)/', $description, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

        $json = [
            'root' => [
                'children' => []
            ]
        ];

        $paragraph = [
            'type' => 'paragraph',
            'direction' => 'ltr',
            'format' => '',
            'indent' => 0,
            'version' => 1,
            'children' => []
        ];

        foreach ($segments as $segment) {
            $element = [
                'detail' => 1,
                'format' => 0,
                'mode' => 'normal',
                'style' => '',
                'version' => 1
            ];

            if (in_array($segment, $stocks)) {
                $element['mode'] = 'segmented';
                $element['type'] = 'instrument';
                $element['text'] = $segment;
                $element['instrumentName'] = $segment;
            }
            else if (in_array($segment, $hashtags)) {
                $element['type'] = 'sewer';
                $element['mode'] = 'segmented';
                $element['text'] = $segment;
                $element['sewerName'] = $segment;
            }
            else {
                $element['type'] = 'text';
                $element['text'] = $segment;
            }

            $paragraph['children'][] = $element;
        }

        $childrenWrapper[] = $paragraph;

        $rootNodeMeta = [
            'type' => 'root',
            'direction' => 'ltr',
            'format' => '',
            'indent' => 0,
            'version' => 1,
            'children' => $childrenWrapper
        ];

        $json['root'] = $rootNodeMeta;

        return [
            'json' => json_encode($json),
            'hashtags' => $hashtags
        ];
    }

    public function getTweetDetail(Request $request)
    {
        // dd($request->all());
        $content = str_replace(["\r\n", "\n", "\r"], ' ', $request?->rawContent);

        try {
            $pattern = '/\$[A-Za-z]{1,5}\b/';
            preg_match_all($pattern, $content, $matches);
            $stockTickers = $matches[0];
            $stockTickers = array_unique($stockTickers);

            $badges = Badge::all();
            $badges = BadgeResource::collection($badges);

            $response['description'] = $content;
            $response['badges'] = $badges;

            $gpt_res = $this->analyzeTweet($content);
            $gpt_instruments = json_decode($gpt_res, true);
            $response['instruments'] = $gpt_instruments;

            // $gpt_instruments = collect($gpt_instruments);

            // $newTickers = [];
            // foreach ($stockTickers as $ticker) {
            //     // remove first character $
            //     $ticker = substr($ticker, 1);
            //     $stock = $gpt_instruments->where('ticker', $ticker)->first();
            //     if ($stock) {
            //         $newTickers[]['ticker'] = $stock;
            //         $newTickers[]['sentiment'] = $stock['sentiment'];

            //         array_push($newTickers, $stock);
            //     }
            // }

            // $response['instruments'] = $newTickers;

            return response()->json($response, 200);
        } catch (Exception $e) {
            return response()->json(['error' => 'Failed to parser tweet'], 500);
        }
    }
}
