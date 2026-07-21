<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\PostStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Http\Resources\PostJsonApiResource;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;


class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Post::published()->with(
            [
                'category:id,name',
                'user:id,name,username,avatar'
            ]
        )->paginate()->toResourceCollection();


    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostRequest $request, PostService $postService): JsonResponse
    {
        try {
            $post = $postService->create($request);
            return response()->json([
                'message' => 'New post created successfully',
                'data' => $post->refresh(),
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create post: ' . $e->getMessage(),
            ], 422);
        }
    }




    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        // Accept: application/json
        if ($post->status !== PostStatus::PUBLISHED) {
            abort(404);
        }
         $post->load(['category:id,name', 'user:id,name,username,avatar']);
           return $post->toResource(PostJsonApiResource::class);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, PostService $postService, Post $post): JsonResponse
    {
        try {
            $post = $postService->update($request, $post);
            return response()->json([
                'message' => 'Post updated successfully',
                'data' => $post,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update post: ' . $e->getMessage(),
            ], 422);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {

        $post->delete();
        return Response::noContent();
    }
}
