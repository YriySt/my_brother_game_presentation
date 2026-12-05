<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('news.index', [
            'posts' => Post::published()->newestFirst()->paginate(config('site.news.per_page')),
        ]);
    }

    public function show(Post $post): View
    {
        // Drafts and scheduled posts are not public, even with a known slug.
        abort_unless($post->isPublished(), 404);

        return view('news.show', [
            'post' => $post,
            'newer' => Post::published()->where('published_at', '>', $post->published_at)->orderBy('published_at')->first(),
            'older' => Post::published()->where('published_at', '<', $post->published_at)->newestFirst()->first(),
        ]);
    }
}
