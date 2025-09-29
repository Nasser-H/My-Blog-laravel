@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Create Post</h1>

    <form action="{{ route('posts.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="title" class="block font-medium">Title</label>
            <input type="text" id="title" name="title" required
                class="w-full border rounded p-2">
        </div>

        <div>
            <label for="content" class="block font-medium">Content</label>
            <textarea id="content" name="content" required
                class="w-full border rounded p-2"></textarea>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Create Post</button>
    </form>
@endsection
