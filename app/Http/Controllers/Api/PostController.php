<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Gate;
use App\Http\Resources\PostResource;
use Illuminate\Auth\Access\AuthorizationException;



class PostController extends Controller
{
    
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */


     public function create(Request $request)
     {
         $request->validate([
             'title'   => 'required|string|max:255',
             'content' => 'required|string',
             'status'  => 'required|in:draft,published',
             'tags'    => 'nullable|array',
             'tags.*'  => 'string|max:50',
         ]);
     
         $post = Post::create([
             'title'   => $request->title,
             'content' => $request->content,
             'status'  => $request->status,
             'user_id' => auth()->user()->id,
         ]);
     
         if (!empty($request->tags)) {
             $tagIds = [];
     
             foreach ($request->tags as $tagName) {
                 $tag = Tag::create(['name' => $tagName]);
                 $tagIds[] = $tag->id;
             }
     
             $post->tags()->sync($tagIds);
         }
         return response()->json([
            'status'  => true,
            'message' => 'Post created successfully',
            'data'    => new PostResource($post->load(['user', 'tags', 'comments'])),
        ], 200);
        
     }
     

    public function update(Request $request, $id)
    {
           $post = Post::where('id' , $id)->first();



            if(!$post){
                return response()->json([
                    'status' => false,
                    'message' => 'Post not found.'
                ], 404);
            }

            try {
            
                Gate::authorize('update', $post);

            } catch (AuthorizationException $e) {
                
                return response()->json([
                    'status' => false,
                    'message' => 'You are not authorized to update this post.'
                ], 403);
            }
    

                $validatedData = $request->validate([
                    'title'   => 'required|string|max:255',
                    'content' => 'required|string',
                    'status'  => 'required|in:draft,published',
                ]);

                $post->update($validatedData);

                return response()->json([
                    'status'  => true,
                    'message' => 'Post updated successfully',
                    'post'    => $post,
                ]);
    }
            

    /**
     * Store a newly created resource in storage.
     */
    public function delete(Request $request, $id)
    {
        $post = Post::where('id' , $id)->first();
        

        if(!$post){
            return response()->json([
                'status' => false,
                'message' => 'Post not found.'
            ], 404);
        }
        
        try {
            
            Gate::authorize('update', $post);

        } catch (AuthorizationException $e) {
            
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to update this post.'
            ], 403);
        }
    
        $post->delete();
    
        return response()->json([
            'status' => true,
            'message' => 'Post deleted successfully'
        ], 200);
    }
    

    /**
     * Display the specified resource.
     */
    public function getPublishedPost(Request $request)
    {
        $query = Post::where('status', 'published')
                      ->with(['user', 'tags', 'comments.user'])
                      ->withCount('comments')
                      ->latest();
                      

         if ($request->has('search') && !empty($request->search)) 
         {
            $query->where('title', 'like', '%' . $request->search . '%');
         }

         if ($request->has('tag') && !empty($request->tag)) {
            $tag = $request->tag;
            $query->whereHas('tags', function ($q) use ($tag) {
                $q->where('name', $tag);
            });
        }

        $posts = $query->paginate(10);
        
        return PostResource::collection($posts)->additional([
                          'status' => true,
                          'message' => 'Published posts fetched successfully',
        ]);
    }


    public function getSinglePost($id)
    {

        $post = Post::with(['user', 'tags', 'comments.user'])
                    ->withCount('comments')
                    ->where('id' , $id)->first();
    
        if (!$post) {
            return response()->json([
                'status' => false,
                'message' => 'Post not found.'
            ], 404);
        }
    
        return (new PostResource($post))->additional([
            'status' => true,
            'message' => 'Post retrieved successfully'
        ]);
    }
    /**
     * Show the form for editing the specified resource.
     */


    /**
     * Update the specified resource in storage.
     */

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
    }
}
