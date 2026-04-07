<?php

namespace App\Nova\Dashboards;

use Laravel\Nova\Cards\Help;
use Laravel\Nova\Dashboards\Main as Dashboard;

use App\Nova\Metrics\TotalUsers;
use App\Nova\Metrics\ImportedUsers;
use App\Nova\Metrics\PostsPerDay;

class Main extends Dashboard
{
    /**
     * Get the cards for the dashboard.
     *
     * @return array
     */
    public function cards()
    {
        return [
            new TotalUsers(),
            new ImportedUsers(),
            new PostsPerDay(),
        ];
    }
}
