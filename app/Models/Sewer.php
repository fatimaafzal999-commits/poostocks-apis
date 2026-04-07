<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sewer extends Model
{
    protected $fillable = ['name'];

    // Define the many-to-many relationship with Post
    public function posts()
    {
        return $this->belongsToMany(Post::class, 'post_sewer');
    }
}
