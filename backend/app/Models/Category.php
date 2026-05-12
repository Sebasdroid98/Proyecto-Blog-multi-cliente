<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Relacion uno a muchos con posts
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
