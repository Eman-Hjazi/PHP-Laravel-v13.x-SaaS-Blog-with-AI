<?php

namespace App\Actions;

use App\Models\Post;
use Illuminate\Support\Str;

class SyncPostTags
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function handle(Post $post, string|array $tags): void
    {
        $tags=is_string($tags) ? explode(',', $tags) : $tags;
        $tagIds = [];
        foreach ($tags as $tag) {
            $tag = trim($tag);
            if (empty($tag)) continue;
            $tag_slug = Str::slug($tag);
            $tag = \App\Models\Tag::firstOrCreate(['slug' => $tag_slug, 'name' => $tag]);
            $tagIds[] = $tag->id;
        }
        $post->tags()->syncWithoutDetaching($tagIds);
    }
}
