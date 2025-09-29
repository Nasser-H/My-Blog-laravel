@extends('layouts.app')
@section('content')
    <h1 class="text-2xl font-bold mb-4">All Posts</h1>

    <div class="space-y-4">
        @foreach ($posts as $post)
            <div class="border p-4 rounded">
                <h2 class="text-xl font-semibold mb-2">{{ $post->title }}</h2>
                <p class="text-gray-700 mb-2">{{ Str::limit($post->content, 100) }}</p>
                <a href="{{ route('posts.show', $post->id) }}" class="text-blue-600 hover:underline">Read More</a>
            </div>
        @endforeach
    </div>
@endsection