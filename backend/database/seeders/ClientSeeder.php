<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Client::create([
            'name' => 'Blog Principal',
            'slug' => 'blog-principal',
            'domain' => 'localhost',
            'description' => 'Cliente principal del sistema',
            'status' => 'active'
        ]);
    }
}
