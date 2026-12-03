<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $table = 'Gallery';

    protected $fillable = ['title', 'movie_id', 'image', 'status',];

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

}
