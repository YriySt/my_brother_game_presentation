<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Database\Factories\PostFactory;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * A news / devlog entry. The body is Markdown; raw HTML in it is escaped.
 */
#[Fillable(['slug', 'title', 'excerpt', 'body', 'cover_path', 'cover_width', 'cover_height', 'published_at'])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory, HasTranslations;

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'excerpt' => 'array',
            'body' => 'array',
            'cover_width' => 'integer',
            'cover_height' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // The cover goes away together with the post.
        static::deleted(fn (self $post) => $post->cover_path && static::disk()->delete($post->cover_path));
    }

    public static function disk(): Filesystem
    {
        return Storage::disk(config('site.screenshots.disk'));
    }

    /** Visible on the site: has a publication date that is not in the future. */
    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeNewestFirst(Builder $query): void
    {
        $query->orderByDesc('published_at')->orderByDesc('id');
    }

    public function isPublished(): bool
    {
        return $this->published_at !== null && ! $this->published_at->isFuture();
    }

    /** "Draft", "Scheduled" or "Published", for the admin panel. */
    public function status(): string
    {
        return match (true) {
            $this->published_at === null => 'Draft',
            $this->published_at->isFuture() => 'Scheduled',
            default => 'Published',
        };
    }

    /** "December 5, 2026" / "5 декабря 2026 г." in the current language. */
    public function publishedDate(): string
    {
        return $this->published_at?->locale(app()->getLocale())->isoFormat('LL') ?? '';
    }

    public function coverUrl(): ?string
    {
        return $this->cover_path ? static::disk()->url($this->cover_path) : null;
    }

    public function bodyHtml(): HtmlString
    {
        return new HtmlString(Str::markdown($this->translate('body'), [
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 20,
        ]));
    }

    /** The excerpt, or the beginning of the body when there is none. */
    public function summary(int $limit = 180): string
    {
        $excerpt = trim($this->translate('excerpt'));

        if ($excerpt !== '') {
            return $excerpt;
        }

        return Str::of(strip_tags($this->bodyHtml()->toHtml()))->squish()->limit($limit)->toString();
    }

    /** A unique slug made from the title, e.g. "first-look", "first-look-2". */
    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'post';
        $base = Str::limit($base, 100, '');
        $slug = $base;

        for ($i = 2; static::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
