<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Markdown;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Currency;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\HasMany;

use Laravel\Nova\Http\Requests\NovaRequest;

class Instrument extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Instrument>
     */
    public static $model = \App\Models\Instrument::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'company_name';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'company_name',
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

            Select::make('Type')->options([
                'stocks' => 'Stocks',
            ]),
            Text::make('Company Name')->required()->sortable(),
            Text::make('Symbol')->sortable(),
            Currency::make('Price'),
            Number::make('Volume')->step(0.01),
            Number::make('Price Movement')->step(0.01),
            Number::make('52_week_high')->step(0.01),
            Number::make('52_week_low')->step(0.01),
            Number::make('Market Cap')->step(0.01),
            Number::make('Earnings Per Share Eps')->step(0.01),
            Text::make('Exchange')->sortable(),
            Text::make('Sector')->sortable(),
            Date::make('Date Updated')->required(),
            Image::make('Icon'),

            Markdown::make('description'),
            HasMany::make('Metatags', 'metatags', Metatag::class), // Add this line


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
