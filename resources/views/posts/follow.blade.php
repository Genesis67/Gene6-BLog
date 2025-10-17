@extends('layouts.app')

@section('content')
<div class="py-12 bg-gray-50 dark:bg-gray-900">
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
<div class="bg-white dark:bg-gray-800 overflow-hidden rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700">
<div class="p-8 text-gray-900 dark:text-gray-100">
<!-- Top Section with Back Link and User Name -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 border-b border-gray-200 dark:border-gray-700 pb-4">
<a href="{{ route('posts.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 dark:hover:text-indigo-300 font-semibold transition-colors duration-200 ease-in-out flex items-center mb-4 sm:mb-0">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
</svg>
Back to all posts
</a>
<h2 class="text-3xl font-extrabold">{{$user->name}}</h2>
</div>

                <!-- Follow/Unfollow Button -->
                @auth
                    @if (auth()->user()->isNot($user))
                        <div class="mb-6 flex justify-center sm:justify-start">
                            @if (auth()->user()->isFollowing($user))
                                <form action="{{route('user.unfollow', $user)}}" method="Post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-6 py-2 bg-red-500 text-white font-bold rounded-full text-lg hover:bg-red-600 transition-all duration-300 ease-in-out shadow-lg transform hover:scale-105">UnFollow</button>
                                </form>
                            @else
                                <form action="{{route('user.follow', $user)}}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-bold rounded-full text-lg hover:bg-blue-700 transition-all duration-300 ease-in-out shadow-lg transform hover:scale-105">Follow</button>
                                </form>
                            @endif
                        </div>
                    @endif
                @endauth

                <!-- Followers/Following Counts -->
                <div class="flex justify-center sm:justify-start items-center space-x-8 text-gray-600 dark:text-gray-400">
                    <p class="text-base">
                        <span class="font-bold text-gray-900 dark:text-white">{{$user->followers->count()}}</span>
                        Followers
                    </p>
                    <p class="text-base">
                        <span class="font-bold text-gray-900 dark:text-white">{{$user->following->count()}}</span>
                        Following
                    </p>
                </div>

                <!-- Success Message (Placeholder) -->
                <!-- Add your success message component here if needed -->
            </div>
        </div>
    </div>
</div>

@endsection