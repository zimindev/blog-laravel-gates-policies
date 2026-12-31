<?php

public function view(?User $user, Post $post): bool
{
    return $post->is_published || $user?->id === $post->user_id;
}

public function create(User $user): bool
{
    return $user->hasVerifiedEmail();
}

public function update(User $user, Post $post): Response
{
    return $user->id === $post->user_id
        ? Response::allow()
        : Response::denyAsNotFound();
}
