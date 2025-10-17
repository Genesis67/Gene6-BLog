@extends('layouts.app')

@section('content')
 
<div class="container mx-auto px-6 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Latest Posts</h1>
        @auth
            <a href="{{ route('posts.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition duration-300">
                Create New Post
            </a>
        @endauth
                 <!--  success message -->
     @if(session('success'))
                <div class="bg-green-100 text-green-700 p-2 rounded-md mb-4 border border-green-200">
                    {{ session('success') }}
                </div>
            @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($posts as $post)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                
                <div class="p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">
                        <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4">
                        By <span class="text-gray-800"><a href="{{route('posts.followPage', $post->user->id)}}"> {{$post->user->name }} </a></span> on {{ $post->created_at->format('M d, Y') }}
                    </p>
                    <span class="text-sm text-gray-500">{{ $post->likes()->count() }} likes</span><br>
                    <p class="text-gray-700 text-base mb-4">{{ Str::limit($post->content, 150) }}</p>
                    <div class="flex justify-between items-center">
                        <a href="{{ route('posts.show', $post) }}" class="text-indigo-600 hover:underline">Read More &rarr;</a>
                        @auth
                            @if(Auth::id() === $post->user_id)
                                <div class="flex space-x-2">
                                    <a href="{{ route('posts.edit', $post) }}" class="text-blue-600 hover:underline">Edit</a>
                                    <form action="{{ route('posts.destroy', $post) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Are you sure you want to delete this post?')">Delete</button>
                                    </form>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        @endforeach
    </div>
   
</div>
@endsection