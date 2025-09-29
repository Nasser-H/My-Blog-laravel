@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">{{ $post->title }}</h1>
    <p class="text-gray-700 mb-4">{{ $post->content }}</p>
    <a href="{{ route('posts.index') }}" class="text-blue-600 hover:underline">Back to Posts</a>
@endsection
