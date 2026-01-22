<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use App\Models\Post;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{
    public function update(User $user, Comment $comment)
    {
        return $comment->user_id === $user->id
        ? Response::allow()
        : Response::deny('You do not own this comment.');
    }

    public function delete(User $user, Post $comment)
    {
        return $comment->user_id === $user->id 
        ? Response::allow()
        : Response::deny('You do not own this comment.');
    }
}