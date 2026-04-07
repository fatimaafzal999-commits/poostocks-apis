<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\InstrumentResource;
use App\Http\Resources\PostResource;
use App\Http\Resources\BadgeResource;
use App\Http\Resources\UserResource;
use App\Models\Badge;
use App\Models\Instrument;
use App\Models\Post;
use App\Models\Sewer;
use App\Models\User;
use App\Models\InstrumentPost;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use DB;

class GeneralController extends ResponseController
{
    public function instrumentList()
    {
        $query = urldecode(request()->get('query'));

        $instrumentsQuery = Instrument::where('type', 'stocks')->select('id', 'company_name', 'symbol', 'type', 'icon', 'security');

        if ($query != '') {
            $instrumentsQuery->where(function ($q) use ($query) {
                $lowercaseQuery = strtolower($query);
                $q->whereRaw('LOWER(company_name) LIKE ?', ["%$lowercaseQuery%"])
                    ->orWhereRaw('LOWER(symbol) LIKE ?', ["%$lowercaseQuery%"]);
            })->take(5);
        } else {
            $instrumentsQuery->orderBy('symbol')->take(20);
        }

        $instruments = $instrumentsQuery->get();

        if ($query !== '' && request()->get('sendPopular') == 1 && $instruments->isEmpty()) {
            $instruments = Instrument::where('type', 'stocks')->select('id', 'company_name', 'symbol', 'type', 'icon', 'security')
                ->join('instrument_post', 'instruments.id', '=', 'instrument_post.instrument_id')
                ->selectRaw('COUNT(instrument_post.post_id) as post_count')
                ->groupBy('instruments.id', 'instruments.company_name', 'instruments.symbol', 'instruments.type', 'instruments.icon')
                ->orderByDesc('post_count')
                ->take(5)
                ->get();
        }

        return $this->sendResponse(InstrumentResource::collection($instruments), 'Instruments successfully retrieved!');
    }

    public function trendingMoodList()
    {
        $days = 7;
        $startDate = Carbon::now()->subDays($days);
        $endDate = Carbon::now();

        $badges = Badge::with(['instrumentPosts.post', 'instrumentPosts.instrument'])
        ->whereHas('instrumentPosts', function ($q) use ($startDate, $endDate) {
            $q->whereHas('post', function ($w) use ($startDate, $endDate) {
                $w->whereBetween('created_at', [$startDate, $endDate]);
            });
        })->select('id', 'name')->get();

        // dd($badges);

        $newCol = collect([]);
        foreach ($badges as $key => $badge) {
            $badgePostsCount = $badge?->instrumentPosts?->groupBy('instrument_id')->map(function ($group) {
                return $group;
            });

            $badgeWithMostPosts = $badgePostsCount->sortDesc()->keys()->first();
            $postsOfBadgeWithMostPosts = $badge?->instrumentPosts?->where('instrument_id', $badgeWithMostPosts);
            $badge->total_posts = $postsOfBadgeWithMostPosts->groupBy('instrument.symbol');

            $newCol->push($badge);
        }

        $moodList = collect([]);
        foreach ($newCol as $key => $value) {
            foreach ($value->total_posts as $stock => $stockPosts) {
                $moodList->push([
                    'badge_name' => $value->name,
                    'stock' => $stock,
                    'total_posts' => $stockPosts->count(),
                    'total_users' => $stockPosts->unique('post.user_id')->count(),
                    'days' => $days
                ]);
                break;
            }
        }

        return $this->sendResponse($moodList, 'Trending mood successfully retrieved!');
    }

    public function badgeList()
    {
        $badges = Badge::select('id', 'name', 'short_name', 'icon')->get();
        $badges = BadgeResource::collection($badges);
        return $this->sendResponse($badges, 'Badge successfully retrieved!');
    }

    public function sewerByName(Request $request)
    {
        $sewers = Sewer::select('id', 'name')->where('name', 'LIKE', '%' . urldecode($request->get('query')) . '%')
            ->take(5)
            ->get();

        return $this->sendResponse($sewers, 'Sewer successfully retrieved!');
    }

    public function userDetail($username)
    {

        $user = User::where('username', $username)->first();

        if (is_null($user)) {
            return $this->sendError([], 'User not found.', 404);
        }

        $data['user'] = new UserResource($user);
        $data['userJoinedAt'] = Carbon::parse($user->created_at)->format('Y');
        $data['isFollowed'] = Auth::check() ? Auth::user()->isFollowing($user) : 0;
        $data['followingCount'] = $user->followingCount();
        $data['followersCount'] = $user->followersCount();
        $data['is_same_user'] = Auth::check() && Auth::user()->id == $user->id ? true : false;
        $data['totalPostLikes'] = $user->likes()->where('likable_type', 'App\Models\Post')->count();

        $posts = $user->posts()->where(function ($query) use ($user) {
            $query->whereNotNull('uid')->where('uid', '!=', '')
                ->whereNull('parent_post_id')
                ->whereNotIn('id', $user->hiddenPosts->pluck('id')->toArray());
        })

            ->whereHas('user')
            ->with('user')
            ->with('comments')
            ->orderByDesc('created_at')
            ->paginate(10);


        $pagination = [
            'total' => $posts->total(),
            'per_page' => $posts->perPage(),
            'current_page' => $posts->currentPage(),
            'last_page' => $posts->lastPage(),
            'next_page_url' => $posts->nextPageUrl(),
            'prev_page_url' => $posts->previousPageUrl(),
        ];

        $data['posts'] = PostResource::collection($posts);

        return $this->sendResponse(['data' => $data, 'pagination' => $pagination,], 'Posts successfully retrieved!');
    }

    public function sewerDetail($sewer)
    {
        $sewer = Sewer::where('name', $sewer)->first();

        if (is_null($sewer)) {
            return $this->sendError([], 'Sewer not found.');
        }

        $data['sewer'] = $sewer;

        $posts = $sewer->posts()
            ->orderByDesc('created_at')
            ->paginate(10);


        $pagination = [
            'total' => $posts->total(),
            'per_page' => $posts->perPage(),
            'current_page' => $posts->currentPage(),
            'last_page' => $posts->lastPage(),
            'next_page_url' => $posts->nextPageUrl(),
            'prev_page_url' => $posts->previousPageUrl(),
        ];

        $data['posts'] = PostResource::collection($posts);

        return $this->sendResponse(['data' => $data, 'pagination' => $pagination,], 'Sewer posts successfully retrieved!');
    }

    public function getMeta(Request $request)
    {
        $domain = $request->input('domain');
        $html = file_get_contents($domain);

        // Use regular expressions to extract the meta title and description
        preg_match('/<title>([^<]*)<\/title>/', $html, $titleMatches);
        preg_match('/<meta name="description" content="([^"]*)"/', $html, $descriptionMatches);

        $meta = [
            'title' => isset($titleMatches[1]) ? $titleMatches[1] : '',
            'description' => isset($descriptionMatches[1]) ? $descriptionMatches[1] : '',
        ];

        return response()->json($meta);
    }

    public function getPopularInstruments()
    {
        // Query to get popular instruments' symbols that are mostly added in posts
        $popularInstruments = Instrument::select('instruments.symbol')
            ->join('instrument_post', 'instruments.id', '=', 'instrument_post.instrument_id')
            ->selectRaw('COUNT(instrument_post.post_id) as post_count')
            ->groupBy('instruments.symbol')
            ->orderBy('post_count', 'desc')
            ->get();

        return $this->sendResponse($popularInstruments, 'Posts successfully retrieved!');
    }

    public function getInstrumentDetails($symbol)
    {
        // Find the instrument by symbol
        $instrument = Instrument::where('symbol', urldecode($symbol))->with('metatags')->first();

        if (!$instrument) {
            return $this->sendError([], 'Instrument not found.', 404);
        }

        // Check if the authenticated user has joined the instrument
        if (auth()->check()) {
            $user = auth()->user();
            $hasJoined = $user->instruments->contains($instrument);
            $data['userHasJoinedInstrument'] = $hasJoined;
            // Get all posts related to the instrument and hide reported annd hidden posts
            $relatedPosts = $instrument->posts()->whereNotIn('id', $user->hiddenPosts->pluck('id')->toArray())->get();
        } else {
            $data['userHasJoinedInstrument'] = false;
            // Get all posts related to the instrument
            $relatedPosts = $instrument->posts;
        }

        $data['instrument'] = new InstrumentResource($instrument);


        $data['relatedPosts'] = PostResource::collection($relatedPosts->sortByDesc('created_at'));

        return $this->sendResponse($data, 'Data successfully retrieved!');
    }

    public function joinInstrument(Request $request, $instrumentSymbol)
    {
        $user = $request->user(); // Retrieve the authenticated user

        $instrument = Instrument::where('symbol', $instrumentSymbol)->first();

        if (!$instrument) {
            return $this->sendResponse([], 'Instrument not found');
        }

        // Check if the user is already joined to the instrument
        if ($user->instruments->contains($instrument)) {
            // User is already joined, so detach (unfollow) the instrument
            $user->instruments()->detach($instrument);
            return $this->sendResponse([], 'User has successfully unfollowed the instrument.');
        } else {
            // User is not joined, so attach (follow) the instrument
            $user->instruments()->attach($instrument);
            return $this->sendResponse([], 'User has successfully followed the instrument.');
        }
    }

    public function filterInstrumentsByType(Request $request)
    {
        $columnName = $request->get('columnName');
        $type = $request->get('type');

        // Validate if the provided column exists in the Instrument model
        $validColumns = Schema::getColumnListing('instruments');

        if (!in_array($columnName, $validColumns)) {
            return $this->sendError('Invalid column name', 400);
        }

        // Define the default order (ascending) for performance-related types
        $orderDirection = 'asc';

        // If the type is 'overpriced', set the order direction to descending
        if ($type === 'overpriced') {
            $orderDirection = 'desc';
        }

        // Query to filter instruments based on the provided column name and type
        $filteredInstruments = Instrument::where('type', 'stocks')->whereNotNull($columnName)->orderBy($columnName, $orderDirection)->limit(4)->get();

        return $this->sendResponse(InstrumentResource::collection($filteredInstruments), 'Filtered instruments successfully retrieved!');
    }
}
