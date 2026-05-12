<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Post::create([
            'client_id' => 1,
            'user_id' => 1,
            'category_id' => 1,

            'title' => 'Primer post del blog',

            'slug' => 'primer-post-del-blog',

            'excerpt' => 'Este es el resumen del primer post',

            'content' => '
                Bienvenido al sistema de blog multi-cliente
                desarrollado con Laravel 12.
            ',

            'status' => 'published',

            'published_at' => now()
        ]);
    }
}
