@extends('layouts.app')


@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg shadow">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                  
                    <h2 class="text-2xl font-bold mb-4">Dashboard</h2>
                    <p class="mb-4">You're logged in!</p>
                    <p class="mb-4">{{$post->name}}</p>
                    


                    <a href="{{ route('posts.index') }}" 
                       class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                        Go to Blog Posts
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
