<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use URL;

class BadgeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name ?? '',
            'short_name' => $this->short_name ?? '',
            'description' => $this->description ?? '',
            'color_code'=> $this->color_code ?? '',
            'icon' => asset('storage') .'/'. $this->icon,
        ];
    }
}
