<?php
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// This will be the main page showing all blog posts
Route::get('/', [PostController::class, 'index'])->name('posts.index');


// All posts-related routes, except for the index and show methods, require authentication.
Route::middleware('auth')->group(function() {
    Route::resource('posts', PostController::class)->except(['index', 'show']);
 });

 //create a public route for viewing individual post
 Route::get('/posts/{post}',[PostController::class, 'show'])->name('posts.show');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/dashbord', [PostController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');
Route::post('/comment', [CommentController::class, 'store'])->name('comment.store');

Route::middleware(['auth'])->group(function(){
Route::get('/comment/{comment}/edit', [CommentController::class, 'edit'])->name('comment.edit');
Route::put('/comment/{comment}/edit', [CommentController::class, 'update'])->name('comment.update');
});


Route::post('/posts/{post}/like', [LikeController::class, 'store'])->name('posts.like');
Route::delete('/posts/{post}/unlike', [LikeController::class, 'destroy'])->name('posts.unlike');


Route::get('/follow/{id}', [FollowController::class, 'FollowPage'])->name('posts.followPage');
Route::post('/user/{user}/follow', [FollowController::class, 'store'])->name('user.follow');
Route::delete('/user/{user}/follow', [FollowController::class, 'destroy'])->name('user.unfollow');

 // The profile routes from Laravel Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
require __DIR__.'/auth.php';
