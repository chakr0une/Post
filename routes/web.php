<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/posts', function () {
    $posts = [
        ['name' => 'Soufian', 'age' => '21', 'id' => '1'],
        ['name' => 'Ali', 'age' => '19', 'id' => '2'],
    ];

    return view('posts.index', ['greeting' => 'hello', 'posts' => $posts]);
});

Route::get('/posts/create', function () {
    return view('posts.create');
});

Route::get('/posts/{id}', function ($id) {
    return view('posts.show')->with('id', $id);
});
