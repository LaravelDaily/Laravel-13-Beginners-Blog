@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <article>
        <h1 class="text-2xl font-semibold">{{ $post->title }}</h1>
        <div class="text-sm text-gray-500 mt-1">
            {{ $post->published_at->format('M d, Y') }}
            @if ($post->category)
                &middot; {{ $post->category->name }}
            @endif
        </div>
        <div class="mt-6 leading-relaxed text-gray-700 whitespace-pre-line">{{ $post->body }}</div>
    </article>

    <a href="{{ route('posts.index') }}" class="inline-block mt-8 text-sm text-gray-500 hover:underline">&larr; Back to posts</a>
@endsection
