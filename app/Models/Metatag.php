<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Metatag extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'taggable_id', 'taggable_type'];

    public function taggable()
    {
        return $this->morphTo();
    }
}
