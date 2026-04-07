<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstrumentPost extends Model
{
    use HasFactory;

    protected $table = 'instrument_post';

    public function badge()
    {
        return $this->belongsTo(Badge::class, 'badge_id');
    }

    public function instrument()
    {
        return $this->belongsTo(Instrument::class, 'instrument_id');
    }

    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id');
    }
}
