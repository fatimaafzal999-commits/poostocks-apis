<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Http\Requests\NovaRequest;
use Illuminate\Support\HtmlString;
use JoshMoreno\Html\Html;
use Log;

class Post extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Post>
     */
    public static $model = \App\Models\Post::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'id';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id',
    ];

    /**
     * Get the fields displayed by the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('User'),
            Text::make('Description', function () {
                if (is_null($this->description) || empty($this->description) || $this->description == 'null') {
                    return null;
                }

                $descriptionContent = "";
                $description = json_decode($this->description);
                $nodes = $description?->root?->children[0]?->children ?? [];
                $baseUrl = env('FRONTEND_URL');


                try {
                    foreach ($nodes as $node) {

                        $text = $node->text;
                        $text = preg_replace('/[^\x00-\x7F]+/', '', $text);

                        Log::info([$this->id, $text]);

                        if ($node->type == 'text') {
                            if ((strlen($text) ?? 0) > 30) {
                                $text = substr($text, 0, 30) ?? '' . '<br>';
                            }

                            $descriptionContent .= $text . "\n";
                        }
                        else if ($node->type == 'instrument') {
                            $trimmedText = substr($text, 1);
                            $url = $baseUrl . '/stock/' . $trimmedText;
                            $descriptionContent .= "<a style='color: rgb(237, 108, 2)' href='{$url}'>{$text}</a>\n";
                        }
                        else if ($node->type == 'mention') {
                            $url = $baseUrl . '/' . $text;
                            $descriptionContent .= "<a style='color: rgb(237, 108, 2)' href='{$url}'>{$text}</a>\n";
                        }
                        else if ($node->type == 'sewer') {
                            $trimmedText = substr($text, 1);
                            $url = $baseUrl . '/sewer/' . $trimmedText;
                            $descriptionContent .= "<a style='color: rgb(237, 108, 2)' href='{$url}'>{$text}</a>\n";
                        }
                    }
                } catch (\Throwable $th) {
                    
                }

                return $descriptionContent;
            })->asHtml(),
            Text::make('Image', function () {
                if (!is_null($this->image)) {
                    return "<a style='color: rgb(237, 108, 2)' href='{$this->image}'>Image</a>";
                }
            })->asHtml(),
            Text::make('GIF', function () {
                if (!is_null($this->gif_url)) {
                    return "<img src='{$this->gif_url}' style='width: 100px;' />";
                }
            })->asHtml(),
        ];

    }

    /**
     * Get the cards available for the request.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function cards(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function filters(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function lenses(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function actions(NovaRequest $request)
    {
        return [];
    }
}
