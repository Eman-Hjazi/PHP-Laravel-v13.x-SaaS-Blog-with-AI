<?php

namespace App\Http\Controllers;

use App\Enums\PostStatus;
use App\Events\PostViewed;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts =Post::query()->published()->latest()->get();
        return view('posts.index', [
            'posts' => $posts
        ]);
    }


    public function show(string $slug = '')
    {
        $post =Post::query()
        ->published(now()->addDays(10))
        ->slug($slug)
        ->firstOrFail();
        //event('post.viewed', $post);
        broadcast(new PostViewed($post))->toOthers();

        return view('posts.show', [
            'post' => $post,
        ]);
    }
}
