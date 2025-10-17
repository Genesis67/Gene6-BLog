@extends('layouts.app')
@section('content')
    <div class="max-w-3xl mx-auto mt-8 bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center justify-between mb-4">
            <a href="{{ route('posts.index') }}" class="text-gray-600 hover:underline">&larr; Back to all posts</a>
        </div>
        <h2 class="text-2xl font-bold mb-4">Comments</h2>
           
        <!-- The comments loop goes here -->
            <div class="mb-4 p-4 border border-gray-200 bg-white rounded-lg shadow-sm">
                    <form action="{{route('comment.update', $comment)}}" method="POST">
                     @csrf
    @method('PUT')
      <!-- Validation Errors -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
     <textarea name="body" class="w-full p-2 border border-gray-300 rounded-md" rows="3" required placeholder="">{{ old('body', $comment->body) }}</textarea>
      <button type="submit" class="mt-2 px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors">edit Comment</button>

                </form>
            </div>
            </div>
    </div>
              <!--  success message -->
     @if(session('success'))
                <div class="bg-green-100 text-green-700 p-2 rounded-md mb-4 border border-green-200">
                    {{ session('success') }}
                </div>
            @endif
</div>
@endsection
