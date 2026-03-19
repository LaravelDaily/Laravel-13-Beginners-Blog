<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::query()
            ->with('category')
            ->when($request->integer('category_id'), fn ($query, $categoryId) => $query->where('category_id', $categoryId))
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->paginate(10);

        $categories = Category::query()
            ->withCount('posts')
            ->orderBy('name')
            ->get();

        return view('posts.index', [
            'posts' => $posts,
            'categories' => $categories,
            'currentCategoryId' => $request->integer('category_id'),
        ]);
    }

    public function show(Post $post): View
    {
        $post->load('category');

        $categories = Category::query()
            ->withCount('posts')
            ->orderBy('name')
            ->get();

        return view('posts.show', [
            'post' => $post,
            'categories' => $categories,
        ]);
    }
}
