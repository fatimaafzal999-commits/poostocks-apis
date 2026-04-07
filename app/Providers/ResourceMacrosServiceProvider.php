<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Http\Resources\Json\JsonResource;

class ResourceMacrosServiceProvider extends ServiceProvider
{
    public function boot()
    {
        JsonResource::macro('customFormatCreatedAt', function () {
            $now = now();
            $diff = $this->created_at->diff($now);

            if ($diff->y >= 1) {
                return $this->created_at->format('M j, Y'); // If the difference is at least 1 year, display the date as "Month Day" (e.g., "Nov 1")
            } elseif ($diff->m >= 1) {
                return $diff->m . 'm'; // If the difference is at least 1 month, display the months followed by 'm' (e.g., "1m")
            } elseif ($diff->d >= 1) {
                return $this->created_at->format('M j'); // If the difference is at least 1 day, display the days followed by 'd' (e.g., "5d")
            } elseif ($diff->h >= 1) {
                return $diff->h . 'h'; // Display the hours followed by 'h' for differences less than 1 day (e.g., "5h")
            } elseif ($diff->i >= 1) {
                return $diff->i . 'm'; // Display the minutes followed by 'm' for differences less than 1 hour (e.g., "30m")
            } else {
                return 'just now'; // Display "just now" for differences less than 1 minute
            }
        });

        JsonResource::macro('customFormatUpdatedAt', function () {
            $now = now();
            $diff = $this->updated_at->diff($now);

            if ($diff->y >= 1) {
                return $this->updated_at->format('M j, Y'); // If the difference is at least 1 year, display the date as "Month Day" (e.g., "Nov 1")
            } elseif ($diff->m >= 1) {
                return $diff->m . 'm'; // If the difference is at least 1 month, display the months followed by 'm' (e.g., "1m")
            } elseif ($diff->d >= 1) {
                return $this->updated_at->format('M j'); // If the difference is at least 1 day, display the days followed by 'd' (e.g., "5d")
            } elseif ($diff->h >= 1) {
                return $diff->h . 'h'; // Display the hours followed by 'h' for differences less than 1 day (e.g., "5h")
            } elseif ($diff->i >= 1) {
                return $diff->i . 'm'; // Display the minutes followed by 'm' for differences less than 1 hour (e.g., "30m")
            } else {
                return 'just now'; // Display "just now" for differences less than 1 minute
            }
        });
    }
}
