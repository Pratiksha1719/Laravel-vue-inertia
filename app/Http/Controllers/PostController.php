<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');

        $query = Post::query();

       
        if ($status) {
            $query->where('status', $status);
        }
         
        $postData = $query->get();
        return Inertia::render('post/Index', [
            'postData' => $postData
        ]);
    }

    public function create()
    {
        return Inertia::render('post/Create');
    }

    public function store(StorePostRequest $request)
    {
        Post::create($request->validated());
        return redirect()->route('post.index')
            ->with('success', 'Post created successfully!');
    }

    public function edit($id)
    {
        $postData = Post::where('id', $id)->first();
        return Inertia::render('post/Edit', [
            'postData' => $postData
        ]);
    }

    public function update(Post $post, Request $request)
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
        ]);
        $post->update($validated);
        return redirect()->route('post.index')
            ->with('success', 'Post updated successfully!');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('post.index')
            ->with('success', 'Post deleted successfully!');
    }
}
