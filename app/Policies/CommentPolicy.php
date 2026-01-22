<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{
    public function update(User $user, Comment $comment)
    {
        if($comment->user_id !== $user->id){
            return Response::deny('You do not own this comment.');
        }
        else if($user->subscription !== 'premium'){
            return Response::deny('You do not have permission to edit this comment.');
        }
        return Response::allow();
    }

    public function delete(User $user, Comment $comment)
    {
        if($comment->user_id !== $user->id){
            return Response::deny('You do not own this comment.');
        }
        else if($user->subscription !== 'premium'){
            return Response::deny('You do not have permission to delete this comment.');
        }
        return Response::allow();
    }
}