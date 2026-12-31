<?php

// in a controller
public function update(UpdatePostRequest $request, Post $post)
{
    Gate::authorize('update', $post);
    // ...
}

// in a route
Route::put('/posts/{post}', [PostController::class, 'update'])->can('update', 'post');
Route::post('/posts', [PostController::class, 'store'])->can('create', Post::class);

// anywhere
$user->can('update', $post);
