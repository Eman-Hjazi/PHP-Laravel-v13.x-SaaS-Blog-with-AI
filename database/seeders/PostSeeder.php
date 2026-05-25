<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            'name' => 'General',
            'slug' => 'general',
            'description' => 'General category for uncategorized posts.',
            'parent_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $category = DB::table('categories')
            ->where('slug', 'general')
            ->orderBy('id', 'desc')
            ->limit(1)
            ->first();

        DB::table('posts')->insert([
            'user_id' => 1,
            'category_id' => $category->id,
            'title' => 'First Post',
            'content' => 'This is the content of the first post.',
            'slug' => 'first-post',
            'status' => 'published',
            'cover_image' => null,
            'excerpt' => 'This is the excerpt of the first post.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('posts')->insert([
            'user_id' => 1,
            'category_id' => $category->id,
            'title' => 'Second Post',
            'content' => 'This is the content of the second post.',
            'slug' => 'second-post',
            'status' => 'draft',
            'cover_image' => null,
            'excerpt' => 'This is the excerpt of the second post.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
