<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Post;
use Illuminate\Auth\Access\Response;

class PostPolicy
{
    public function update(User $user, Post $post)
    {
        return $post->user_id === $user->id
        ? Response::allow()
        : Response::deny('You do not own this post.');
    }

    public function delete(User $user, Post $post)
    {
        return $post->user_id === $user->id 
        ? Response::allow()
        : Response::deny('You do not own this post.');
    }
}