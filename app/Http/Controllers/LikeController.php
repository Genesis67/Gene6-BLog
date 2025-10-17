<?php
namespace App\Http\Controllers;
use App\Models\Post;

use Illuminate\Http\Request;

class LikeController extends Controller
//The like controller contains to method , one to store a like and the other to destroy
{
  
    //store a like
    public function store(Post $post){
        //find the authenticated user with auth-user, then uses the likedPost method to interact with the user
        auth()->user()->likedPosts()->attach($post);
        return back()->with('success', 'post liked!');
    }

    //destroy a like
    public function destroy(Post $post){
         auth()->user()->likedPosts()->detach($post);
          return back()->with('success', 'post disliked!');
    }
}
