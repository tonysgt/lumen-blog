<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{

    /**
     * Retrieve all the posts.
     *
     * @param  int  $id
     * @return Response
     */
        public function getAll()
        {
            Log::info('get all posts');
            return Post::all();
        }

     /**
     * Retrieve the post for the given ID.
     *
     * @param  int  $id
     * @return Response
     */
    public function get($id)
    {
        return Post::with('comments')->findOrFail($id);
    }
    
     /**
     * Retrieve the post for the given ID.
     *
     * @param  int  $id
     * @return Response
     */
    public function create(Request $request)
    {

        $this->validate($request, [
                    'title' => 'required|string|max:255',
                    'content' => 'required|string',  
        ]);

        $post = new Post;
        $post->fill($request->all());
        $post->user_id = Auth::user()->id;
        $post->save();

        return Post::findOrFail($post->id);
    }


    /**
     * Retrieve the post for the given ID.
     *
     * @param  int  $id
     * @return Response
     */
    public function update($id, Request $request)
    {
        $this->validate($request, [
                    'title' => 'string|max:255',
                    'content' => 'string',  
        ]);

        $post = Post::findOrFail($id);

        // if($post->user_id != Auth::user()->id){
        //     return response()->json(['error' => 'Unauthorized'], 401, ['X-Header-One' => 'Header Value']);
        // }
        Gate::authorize('update', $post);

        $post->title = $request->title;
        $post->content = $request->content;
        $post->save();

        return Post::findOrFail($post->id);
    }

    /**
     * Update the post for the given ID.
     *
     * @param  int  $id
     * @return Response
     */
    public function delete($id)
    {
        $post = Post::findOrFail($id);
        if($post->user_id != Auth::user()->id){
            return response()->json(['error' => 'Unauthorized'], 401, ['X-Header-One' => 'Header Value']);
        }

        $post->delete();
        return response()->json([
            'message' => 'Post deleted',
        ], 200);
    }


}