<?php
namespace App\Http\Controllers;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    //method to create comment
    public function store(Request $request){
        //validate inputs
$request->validate(['body' => 'required']);
//this builds the full name of the model class you want to attacht the comment to. 
$commentableType = 'App\\Models\\' . $request->input('commentable_type');
//finds the specific item in the database
$commentable = $commentableType::findOrFail($request->input('commentable_id'));

//creates comment in database
$commentable->comments()->create([
    'body' => $request->body,
    //links user id to comment 
    'user_id' => auth()->id(),
]);

return back()->with('success', 'comment added successfully');  
        
    }

    public function edit(Comment $comment){
                Gate::authorize('update-comment', $comment);
        
        return view('posts.editComment', compact('comment'));
    }
public function update(Request $request, Comment $comment) {
    Gate::authorize('update-comment', $comment);
    $validate =  $request->validate();
    $comment->update($validate);

  return back()->with('success', 'Comment updated successfully!');  

}

}
