<?php

namespace App\Models;

use App\Models\Concerns\HasPosition;
use App\Models\Concerns\HasTranslations;
use Database\Factories\ScreenshotFactory;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['path', 'width', 'height', 'alt', 'position'])]
class Screenshot extends Model
{
    /** @use HasFactory<ScreenshotFactory> */
    use HasFactory, HasPosition, HasTranslations;

    protected function casts(): array
    {
        return [
            'alt' => 'array',
            'width' => 'integer',
            'height' => 'integer',
            'position' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // The file goes away together with its database record.
        static::deleted(fn (self $screenshot) => static::disk()->delete($screenshot->path));
    }

    public static function disk(): Filesystem
    {
        return Storage::disk(config('site.screenshots.disk'));
    }

    /** @return BelongsTo<Game, $this> */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function url(): string
    {
        return static::disk()->url($this->path);
    }
}
