<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery_movie extends Model
{
    protected $table = 'gallery_movie';

    protected $fillable = [ 'movie_id' , 'gallery_id'  ];

    public function movie()
    {
        return $this->belongsTo(Movie::class, 'movie_id');
    }
    public function gallery()
    {
        return $this->belongsTo(Gallery::class, 'gallery_id');
    }
}
