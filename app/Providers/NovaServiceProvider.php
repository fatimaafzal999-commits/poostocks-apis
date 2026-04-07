<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Laravel\Nova\Nova;
use Laravel\Nova\NovaApplicationServiceProvider;
use Illuminate\Http\Request;
use Laravel\Nova\Menu\MenuItem;
use Laravel\Nova\Menu\MenuSection;

use Darkcoderse\TwitterTweetSearch\TwitterTweetSearch;

use Illuminate\Console\Command;
use Laravel\Nova\Util;
use Illuminate\Support\Facades\Hash;

use App\Nova\User;
use App\Nova\Sewer;
use App\Nova\Instrument;
use App\Nova\Badge;
use App\Nova\Post;
use App\Nova\Metatag;


use App\Models\Role;
use App\Models\User as BaseUser;

class NovaServiceProvider extends NovaApplicationServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        Nova::createUserUsing(
            function (Command $command) {
                return [
                    $command->ask('Name'),
                    $command->ask('Email Address'),
                    $command->secret('Password'),
                ];
            },
            function ($name, $email, $password) {
                $model = Util::userModel();

                $user = tap((new $model())->forceFill([
                    'name' => $name,
                    'email' => $email,
                    'password' => Hash::make($password),
                ]))->save();

                $adminRole = Role::where('name','admin')->first();
                if ($adminRole) {
                    $user->addRole($adminRole);
                }

                return $user;
            }
        );
    }

    /**
     * Register the Nova routes.
     *
     * @return void
     */
    protected function routes()
    {
        Nova::routes()
                ->withAuthenticationRoutes()
                ->withPasswordResetRoutes()
                ->register();
    }

    /**
     * Register the Nova gate.
     *
     * This gate determines who can access Nova in non-local environments.
     *
     * @return void
     */
    protected function gate()
    {
        $users = BaseUser::whereHasRole('admin')->get()->pluck('email')->toArray();

        Gate::define('viewNova', function ($user) use ($users) {
            return in_array($user->email, $users);
        });
    }

    /**
     * Get the dashboards that should be listed in the Nova sidebar.
     *
     * @return array
     */
    protected function dashboards()
    {
        return [
            new \App\Nova\Dashboards\Main,
        ];
    }

    /**
     * Get the tools that should be listed in the Nova sidebar.
     *
     * @return array
     */
    public function tools()
    {
        return [
            \Laravel\Nova\LogViewer\LogViewer::make(),
            new TwitterTweetSearch,
        ];
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    protected function resources()
    {
        Nova::mainMenu(function (Request $request) {
            return [
                MenuSection::make('Meta', [
                    MenuItem::resource(Badge::class),
                    MenuItem::resource(Sewer::class),
                    MenuItem::resource(Instrument::class),
                ])->icon('clipboard-list')->collapsable(),

                MenuSection::make('Tweet Search')
                    ->path('/twitter-tweet-search')
                    ->icon('at-symbol'),

                MenuSection::make('Admin', [
                    MenuItem::resource(User::class),
                    MenuItem::resource(Post::class),
                ])->icon('view-grid')->collapsable(),

                MenuSection::make(__('Logs'))
                    ->path('/logs')
                    ->icon('lightning-bolt')


            ];
        });

        Nova::resources([
            User::class,
            Badge::class,
            Sewer::class,
            Instrument::class,
            Post::class,
            Metatag::class
        ]);
    }
}
