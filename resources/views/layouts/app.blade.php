<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Blog') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 antialiased">
    <header class="bg-white border-b border-gray-200">
        <div class="mx-auto max-w-5xl px-4 py-4">
            <a href="{{ route('posts.index') }}" class="text-xl font-semibold">Blog</a>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-8">
        <div class="flex gap-8">
            <div class="flex-1 min-w-0">
                @yield('content')
            </div>

            <aside class="w-60 shrink-0">
                <h2 class="font-semibold mb-3">Categories</h2>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('posts.index') }}"
                           class="block px-3 py-1.5 rounded text-sm {{ empty(request('category_id')) ? 'bg-gray-900 text-white' : 'hover:bg-gray-100' }}">
                            All
                        </a>
                    </li>
                    @foreach ($categories as $category)
                        <li>
                            <a href="{{ route('posts.index', ['category_id' => $category->id]) }}"
                               class="block px-3 py-1.5 rounded text-sm {{ request('category_id') == $category->id ? 'bg-gray-900 text-white' : 'hover:bg-gray-100' }}">
                                {{ $category->name }} ({{ $category->posts_count }})
                            </a>
                        </li>
                    @endforeach
                </ul>
            </aside>
        </div>
    </main>
</body>
</html>
