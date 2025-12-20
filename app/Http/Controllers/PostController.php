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
        // Fetches all rows from the posts table
        // $posts = Post::all();

        // Fetches all rows from the posts table but sorted by the created_at column in descending order (newest first).
        $posts = Post::orderBy('created_at', 'desc')->get();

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
    }

    // @desc   Show a single post
    // @route  GET /posts/{id}
    public function show(string $id)
    {
        $post = Post::findOrFail($id);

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
    }
}
