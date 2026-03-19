@extends('layouts.app')

@section('title', 'Latest Posts')

@section('content')
    <h1 class="text-2xl font-semibold mb-6">
        @if ($currentCategoryId && $categories->firstWhere('id', $currentCategoryId))
            {{ $categories->firstWhere('id', $currentCategoryId)->name }}
        @else
            Latest Posts
        @endif
    </h1>

    @forelse ($posts as $post)
        <article class="mb-6 pb-6 border-b border-gray-200 last:border-0">
            <h2 class="text-lg font-semibold">
                <a href="{{ route('posts.show', $post) }}" class="hover:underline">
                    {{ $post->title }}
                </a>
            </h2>
            <div class="text-sm text-gray-500 mt-1">
                {{ $post->published_at->format('M d, Y') }}
                @if ($post->category)
                    &middot; {{ $post->category->name }}
                @endif
            </div>
            <p class="mt-2 text-gray-700">{{ $post->excerpt }}</p>
        </article>
    @empty
        <p class="text-gray-500">No posts found.</p>
    @endforelse

    {{ $posts->links() }}
@endsection
