<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/post', function () {
    $posts = [
        ['name' => 'Soufian', 'age' => '21', 'id' => '1'],
        ['name' => 'Ali', 'age' => '19', 'id' => '2'],
    ];

    return view('post.index', ['greeting' => 'hello', 'posts' => $posts]);
});

Route::get('/post/{id}', function ($id) {
    return view('post.show')->with('id', $id);
});
