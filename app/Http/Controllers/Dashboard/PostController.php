<?php

namespace App\Http\Controllers\Dashboard;

use App\Actions\FileUpload;
use App\Actions\SyncPostTags;
use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function __construct(protected FileUpload $fileUpload, protected SyncPostTags $syncPostTags) {}
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'published');
        $status_options = array_map(function ($value) {
            return ['name' => ucfirst($value), 'count' => Post::query()->where('status', $value)->count()];
        }, [
            'published',
            'draft',
            'archived'
        ]);
        $user = Auth::user();
        $posts = $user->posts()
            ->withTrashed()
            ->with('category')
            ->withCount('comments')
            ->where('status', $status)
            ->where('user_id', Auth::id()) // or $request->user()->id
            ->latest()
            ->get();
        return view('dashboard.posts.index', compact('posts', 'status_options', 'status'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.posts.create', [
            'post' => new Post(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostRequest $request)
    {
        $clean = $request->validated();
        $data = array_merge($clean, [
            'user_id' => Auth::id(),
            'slug' => str()->slug($request->title),
            'status' => 'published',
            'cover_image' => $this->fileUpload->handle('cover', 'covers'),
        ]);
        DB::beginTransaction();
        try {

            $post = Post::create($data);
            //create tags and associated with post
            $this->syncPostTags->handle($post, $clean['tags'] ?? '');
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to create post: ' . $e->getMessage()]);
        }
        return redirect()->route('dashboard.posts.index')->with('status', 'New post created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::findOrFail($id);
        return view('dashboard.posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post = Post::findOrFail($id);
        return view('dashboard.posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, Post $post)
    {
        $oldImage = $post->cover_image;

        $clean = $request->validated();

        if ($request->hasFile('cover')) {
            $clean['cover_image'] = $this->fileUpload->handle('cover', 'covers');
        }

        try {
            DB::transaction(function () use ($post, $clean) {
                $post->update($clean);
                $this->syncPostTags->handle($post, $clean['tags'] ?? '');
            });
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => 'Failed to update post: ' . $e->getMessage()]);
        }

        if ($request->hasFile('cover') && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('dashboard.posts.index', ['status' => $post->status]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        // if ($post->cover_image) {
        //     Storage::disk('public')->delete($post->cover_image);
        // }
        return redirect()->route('dashboard.posts.index', ['status' => 'published']);
    }

    public function restore(string $id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->restore();
        return redirect()->route('dashboard.posts.index', ['status' => 'published']);
    }

    public function forceDelete($id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);

        if ($post->cover_image) {
            Storage::delete($post->cover_image);
        }

        $post->forceDelete();

        return redirect()->route('dashboard.posts.index')
            ->with('success', 'Post permanently deleted.');
    }
}
