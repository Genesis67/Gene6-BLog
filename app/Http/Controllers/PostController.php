<?php
namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Display a listing of posts.
    public function index(){
        $posts = Post::with('user')->latest()->get();
    //return view 
        return view('posts.index', compact('posts'));
    }
   
    
    //dashboard
    public function dashboard(){
      $post = Auth::user();
       return view('dashboard', compact('post'));
    }
    // method to show the form for creating a new post.
    public function create (){
      
        return view('posts.create');
    }

    // Store a newly created post in storage.
    public function store(StorePostRequest $request){
        // Validate user input.
            $validated = $request->validated();

        // Use the authenticated user's posts relationship to create a new post.
        $post = Auth::user()->posts()->create($validated);

        // Redirect to the newly created post's show page.
        return redirect()->route('posts.show', $post)->with('success', 'Post created successfully!');
    }

    // Display the specified post.
    public function show(Post $post){
        // Added the correct view path.
        return view('posts.show', compact('post'));
    }

    // Show the form for updating the specific post.
    public function edit(Post $post){
        // Check if the authenticated user is the owner of the post.
        if(Auth::id()!== $post->user_id){
            abort(403);
        }
        return view('posts.edit', compact('post'));
    }

    // Update the specified post.
    public function update(UpdatePostRequest $request, Post $post){
        // Validate input.
      $validated = $request->validated();
        
        // Update the post.
        $post->update($validated);

        // Redirect to the post's show page after update.
        return redirect()->route('posts.show', $post)->with('success', 'Post updated successfully!');
    }

    // Delete a specific post.
    public function destroy(Post $post){
        // Check if the authenticated user is the owner of the post.
        if(Auth::id()!== $post->user_id){
            abort(403);
        }

        $post->delete();

        // Redirect to the index page after a successful deletion.
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully!');
    }
}