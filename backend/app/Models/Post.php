<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // Relacion muchos a uno con clients
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Relacion muchos a uno con users
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relacion uno a uno con category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relacion muchos a muchos con tags
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
