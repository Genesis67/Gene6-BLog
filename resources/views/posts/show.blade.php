@extends('layouts.app')

@section('title', $post->title)

@section('content')

<div class="container mx-auto px-6 py-8">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="flex items-center justify-between mb-4">
            <a href="{{ route('posts.index') }}" class="text-gray-600 hover:underline">&larr; Back to all posts</a>
        </div>
<!--  post title -->
        <h1 class="text-4xl font-bold text-gray-800 mb-2">{{ $post->title }}</h1>
        <p class="text-gray-600 text-sm mb-4">
            By <span class="text-gray-800">{{ $post->user->name }}</span> on {{ $post->created_at->format('M d, Y') }}
        </p>
        
        <div class="flex items-center text-gray-600 text-sm mb-4">
            <!--  success message -->
     @if(session('success'))
                <div class="bg-green-100 text-green-700 p-2 rounded-md mb-4 border border-green-200">
                    {{ session('success') }}
                </div>
            @endif
    <div class="ml-auto flex items-center space-x-2">
        <!--  like button -->
        <span class="text-sm text-gray-500">{{ $post->likes()->count() }} likes</span>
        @auth
            @if(auth()->user()->likedPosts->contains($post))
                <form action="{{ route('posts.unlike', $post) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded-md text-sm hover:bg-red-600 transition-colors">Unlike</button>
                </form>
            @else
                <form action="{{ route('posts.like', $post) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-1 bg-blue-500 text-white rounded-md text-sm hover:bg-blue-600 transition-colors">Like</button>
                </form>
            @endif
        @endauth
    </div>
</div>

       <!--  post content -->
        <div class="prose max-w-none text-gray-700">
            <div class="p-6 bg-gray-50 rounded-lg shadow-inner text-gray-800 leading-relaxed font-sans">
                <p>{{ $post->content }}</p>
            <!-- edit comment -->
            </div>
        </div>
    </div>
    
    <div class="max-w-3xl mx-auto p-8 bg-gray-50 rounded-xl shadow-lg mt-8">
        @auth
        <!-- Comment Form -->
        <h3 class="text-2xl font-semibold mb-4">Add a Comment</h3>
        <form action="{{ route('comment.store') }}" method="post">
            @csrf
            <input type="hidden" name="commentable_type" value="Post">
            <input type="hidden" name="commentable_id" value="{{ $post->id }}">
            <textarea name="body" class="w-full p-2 border border-gray-300 rounded-md" rows="3" required placeholder="Write your comment here..."></textarea>
            <button type="submit" class="mt-2 px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors">Add Comment</button>
        </form>
        @else
         <!-- Guest Message -->
        <p class="text-gray-600 text-center">
            <a href="{{ route('login') }}" class="text-blue-500 hover:underline">Log in</a> to leave a comment.
        </p>
        @endauth
    </div>
    
    <div class="max-w-3xl mx-auto mt-8 bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-4">Comments</h2>
        <!-- The comments loop goes here -->
        @foreach($post->comments as $comment)
            <div class="mb-4 p-4 border border-gray-200 bg-white rounded-lg shadow-sm">
                <p class="text-gray-800 mb-1">{{ $comment->body }}</p>
                <small class="text-gray-500 text-sm">
                    by {{ $comment->user->name }} on {{ $comment->created_at->format('M d, Y') }}
                </small>
               <a href="{{ route('comment.edit', $comment) }}" class="text-indigo-600 hover:underline">Edit comment</a>
            </div>
        @endforeach
    </div>
</div>
@endsection
