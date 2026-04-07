<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateGainersLosersImage;
use Spatie\Browsershot\Browsershot;

class JobController extends Controller
{
    public function renderGainersLosersImage($symbol,$percentChange, $price)
    {
        return view('job.render-image.gainers-losers', [
            'symbol' => $symbol,
            'percentChange' => $percentChange,
            'price' => $price,
        ]);
    }
}
