<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;


class LinkPreviewController extends ResponseController
{
    public function preview(Request $request)
    {
        $url = $request->input('url');

        $client = new Client();
        $response = $client->get($url);
        $html = $response->getBody()->getContents();

        $crawler = new Crawler($html);

        $title = $crawler->filter('title')->text();
        $description = $crawler->filter('meta[name="description"]')->attr('content');
        $image = $crawler->filter('meta[property="og:image"]')->attr('content');

        $data = [
            'title' => $title,
            'description' => $description,
            'image' => $image
        ];

        return $this->sendResponse($data, 'preview successfully retrieved!');

    }
}
