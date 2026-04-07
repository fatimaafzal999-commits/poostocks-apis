<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'phone' => $this->phone,
            'gender' => $this->gender,
            'image' => $this->image ? (strpos($this->image, 'https') !== false ? $this->image : asset($this->image)) : '',
            'allow_follow' => $this->allow_follow,
            'content_visibility' => $this->content_visibility,
            'active_in_stock_visibility' => $this->active_in_stock_visibility,
            'social_id' => $this->social_id,
            'platform' => $this->platform,
            'followingCount' =>  $this->followingCount() ?? 0,
            'followersCount' => $this->followersCount() ?? 0,
            'token' => $this->remember_token
        ];
    }
}
