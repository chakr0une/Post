<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // @desc Show all posts
    // @route  GET /posts
    public function index()
    {
        $posts = Post::with('user')->orderBy('created_at', 'desc')->paginate(5);

        return view('posts.index')->with('posts', $posts);
    }

    // @desc   Show create post form
    // @route  GET /posts/create
    public function create()
    {
        return view('posts.create');
    }

    // @desc   Store a new post
    // @route  POST /posts
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'flairs' => 'required|string|max:255',
            'body' => 'required|string',
            // 'user_id' => auth()->id(), // attach to logged-in user
        ]);

        Post::create([
            'title' => $validated['title'],
            'flairs' => $validated['flairs'],
            'body' => $validated['body'],
            'user_id' => 1
        ]);
        return redirect()->route('posts.index')->with('success', 'Post was created');
    }

    // @desc   Show a single post
    // @route  GET /posts/{id}
    public function show(string $id)
    {
        $post = Post::with('user')->findOrFail($id);

        return view('posts.show')->with('post', $post);
    }

    // @desc   Show the form for editing a post
    // @route  GET /posts/{id}/edit
    public function edit(string $id)
    {
    }

    // @desc   Update a post
    // @route  PUT /posts/{id}
    public function update(Request $request, string $id)
    {
    }

    // @desc  Delete a post
    // @route DELETE /posts/{id}
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post was deleted');
    }
}
