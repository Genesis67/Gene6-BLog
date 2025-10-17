<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    
    public function FollowPage($id){
         $user = User::findOrFail($id);
       return view('posts.follow', compact('user'));
    }
    public function store(User $user){
        auth()->user()->following()->attach($user);
        return back()->with('success', 'User followed!');
    }
    public function destroy(User $user){
        auth()->user()->following()->detach($user);
           return back()->with('success', 'User Unfollowed!');
    }
}
