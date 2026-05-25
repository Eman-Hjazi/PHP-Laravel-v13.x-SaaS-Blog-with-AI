<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request->query('status','published');
        $status_options=array_map(function($value) {
            return ['name'=>ucfirst($value),'count'=>Post::query()->where('status', $value)->count()];
        }, [
            'published',
            'draft',
            'archived'
        ]);
        $posts = Post::where('status', $status)->latest()->get();
        return view('dashboard.posts.index', compact('posts','status_options','status'));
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
    public function store(Request $request)
    {
        $request->merge([
            'user_id' => 1,
            'slug' => str()->slug($request->title),
            'status'=> 'published'
        ]);
        $post=Post::create($request->all());
        return redirect()->route('dashboard.posts.index', ['status'=>$post->status]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post=Post::findOrFail($id);
        return view('dashboard.posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post =Post::findOrFail($id);
        return view('dashboard.posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        Post::findOrFail($id)->update($request->all());
        return redirect()->route('dashboard.posts.index', ['status'=>$request->query('status','published')]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Post::destroy($id);
        return redirect()->route('dashboard.posts.index', ['status'=>'published']);
    }
}
