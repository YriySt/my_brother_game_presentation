<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Support\Locales;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class PostController extends Controller
{
    public function index(): View
    {
        return view('admin.posts.index', [
            // Drafts (no date) first, then the newest.
            'posts' => Post::query()->orderByRaw('published_at is null desc')->newestFirst()->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.form', ['post' => new Post]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $post = new Post($request->postAttributes());
        $post->slug = $request->validated('slug') ?: Post::uniqueSlug($post->title[Locales::fallback()]);

        $this->saveWithCover($post, $request);

        return to_route('admin.posts.index')->with('status', 'Post added.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', ['post' => $post]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $post->fill($request->postAttributes());
        $post->slug = $request->validated('slug') ?: Post::uniqueSlug($post->title[Locales::fallback()], $post->id);

        $this->saveWithCover($post, $request);

        return to_route('admin.posts.index')->with('status', 'Post saved.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return to_route('admin.posts.index')->with('status', 'Post deleted.');
    }

    /**
     * Stores a new cover (or removes the old one) together with the post.
     * A failed save never leaves an orphaned file behind, and the old file is removed only after success.
     */
    private function saveWithCover(Post $post, PostRequest $request): void
    {
        $oldCover = $post->getOriginal('cover_path');
        $newCover = null;

        if ($image = $request->file('cover')) {
            [$width, $height] = $image->dimensions();
            $newCover = $image->store(config('site.news.covers_directory'), config('site.screenshots.disk'));
            $post->forceFill(['cover_path' => $newCover, 'cover_width' => $width, 'cover_height' => $height]);
        } elseif ($request->boolean('remove_cover')) {
            $post->forceFill(['cover_path' => null, 'cover_width' => null, 'cover_height' => null]);
        }

        try {
            $post->save();
        } catch (Throwable $e) {
            if ($newCover) {
                Post::disk()->delete($newCover);
            }

            throw $e;
        }

        if ($oldCover && $oldCover !== $post->cover_path) {
            Post::disk()->delete($oldCover);
        }
    }
}
