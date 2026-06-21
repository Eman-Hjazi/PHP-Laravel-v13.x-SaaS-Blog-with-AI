<?php

namespace App\Listeners;

use App\Events\PostViewed;
use App\Models\Post;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;

class IncrementPostViews
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */

   public function handle(PostViewed $event): void
    {
        $post = $event->post;

        // Fetch the cookie, defaulting to a JSON representation of an empty array
        $rawCookie = Cookie::get('post_views', '[]');

        // Decode the JSON string into an associative array
        $viewedPosts = json_decode($rawCookie, true);

        // Fallback to an empty array if the cookie data was corrupted/invalid JSON
        if (!is_array($viewedPosts)) {
            $viewedPosts = [];
        }

        // If the post has already been viewed, stop here
        if (in_array($post->id, $viewedPosts)) {
            return;
        }

        // Add the new post ID to the array
        $viewedPosts[] = $post->id;

        // Queue the updated cookie using JSON encoding
        Cookie::queue('post_views', json_encode($viewedPosts), 120);

        // Delete the cookie if needed (e.g., for testing purposes)
        // Cookie::queue(Cookie::forget('post_views'));

        // Increment the database counter
        $post->increment('views');
    }
}
