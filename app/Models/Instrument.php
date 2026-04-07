<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instrument extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [

        'date_updated' => 'date'
    ];


    public function posts()
    {
        return $this->belongsToMany(Post::class, 'instrument_post');
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function metatags()
    {
        return $this->morphMany(Metatag::class, 'taggable');
    }
}
