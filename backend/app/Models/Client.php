<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    // Relacion 1 a muchos con users
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Relacion uno a muchos con posts
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
