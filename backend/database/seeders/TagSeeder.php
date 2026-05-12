<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            'PHP',
            'Laravel',
            'API',
            'MySQL',
            'Docker',
            'Angular'
        ];

        foreach ($tags as $tag) {

            Tag::create([
                'client_id' => 1,
                'name' => $tag,
                'slug' => str($tag)->slug()
            ]);

        }
    }
}
