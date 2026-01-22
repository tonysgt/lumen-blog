<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{


 /**
     * Retrieve the post for the given ID.
     *
     * @param  int  $id
     * @return Response
     */
    public function create($postId, Request $request)
    {

        $this->validate($request, [
                    'content' => 'required|string',  
        ]);

        $comment = new Comment();
        $comment->fill($request->all());
        $comment->user_id = Auth::user()->id;
        $comment->post_id = $postId;
        $comment->save();

        return Comment::findOrFail($comment->id);
    }

     /**
     * Retrieve the post for the given ID.
     *
     * @param  int  $id
     * @return Response
     */
    public function update($postId, $id, Request $request)
    {
        $this->validate($request, [
                    'content' => 'string',  
        ]);

        $comment = Comment::where('post_id', $postId)->findOrFail($id);

        if($comment->user_id != Auth::user()->id || Auth::user()->subscription != 'premium'){
            return response()->json(['error' => 'Unauthorized'], 401, ['X-Header-One' => 'Header Value']);
        }
        $comment->content = $request->content;
        $comment->save();

        return Comment::findOrFail($comment->id);
    }

    /**
     * Update the post for the given ID.
     *
     * @param  int  $id
     * @return Response
     */
    public function delete($postId,$id)
    {
        $comment = Comment::where('post_id', $postId)->findOrFail($id);
        if($comment->user_id != Auth::user()->id || Auth::user()->subscription != 'premium'){
            return response()->json(['error' => 'Unauthorized'], 401, ['X-Header-One' => 'Header Value']);
        }

        $comment->delete();
        return response()->json([
            'message' => 'comment deleted',
        ], 200);
    }
}