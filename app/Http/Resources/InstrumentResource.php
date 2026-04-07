<?php

namespace App\Http\Resources;

use App\Models\Badge;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InstrumentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $symbol = strtolower($this->symbol);
        // $icon = $this->icon ? asset("icons/{$this->icon}") : "https://d1tnqs405b3jfz.cloudfront.net/instrument-logos/{$symbol}.svg";
        return [
            'id' => $this->id,
            'metatags' => MetatagResource::collection($this->metatags),
            'type' => $this->type,
            'symbol' => $this->symbol,
            'icon' => $this->icon,
            'company_name' => $this->security ?? $this->company_name,
            'price' => $this->price,
            'delta_price' => $this->delta_price,
            'delta_price_percent' => $this->deltaPricePercent,
            'volume' => $this->volume,
            'average_volume' => $this->average_volume,
            'market_cap' => $this->market_cap,
            'revenue' => $this->revenue,
            'pe_ratio' => $this->peRatio,
            'performance_history_low' => $this->performance_history_low,
            'performance_history_high' => $this->performance_history_high,
            'performance_history_open' => $this->performance_history_open,
            'performance_history_previous_close' => $this->performance_history_previous_close,
            '52_week_high' => $this->{'52_week_high'},
            '52_week_low' => $this->{'52_week_low'},
            'earnings_per_share_eps' => $this->earnings_per_share_eps,
            'sector' => $this->sector,
            'date_updated' => $this->date_updated,
            'exchange' => $this->exchange,
            'description' => $this->description,
            'price_movement' => $this->price_movement ?? 0,
            'badge' => !is_null($this->pivot) && !is_null($this->pivot->badge_id) ? new BadgeResource(Badge::find($this->pivot->badge_id) ?? null) : null ,
        ];
    }
}
