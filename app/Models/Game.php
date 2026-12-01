<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Support\Locales;
use App\Support\YouTube;
use Database\Factories\GameFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'tagline', 'description', 'trailer_youtube_id'])]
class Game extends Model
{
    /** @use HasFactory<GameFactory> */
    use HasFactory, HasTranslations;

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'tagline' => 'array',
            'description' => 'array',
        ];
    }

    /**
     * The site presents a single game. It is created on first access,
     * so a fresh install works even before the database is seeded.
     */
    public static function current(): self
    {
        return static::query()->oldest('id')->firstOr(fn () => static::create([
            'title' => [Locales::fallback() => config('app.name')],
        ]));
    }

    /** @return HasMany<Feature, $this> */
    public function features(): HasMany
    {
        return $this->hasMany(Feature::class)->ordered();
    }

    /** @return HasMany<Screenshot, $this> */
    public function screenshots(): HasMany
    {
        return $this->hasMany(Screenshot::class)->ordered();
    }

    /**
     * The description is plain text; blank lines separate paragraphs.
     *
     * @return list<string>
     */
    public function descriptionParagraphs(?string $locale = null): array
    {
        $text = trim($this->translate('description', $locale));

        return $text === '' ? [] : preg_split('/\R\s*\R/u', $text);
    }

    public function trailer(): ?YouTube
    {
        return $this->trailer_youtube_id ? new YouTube($this->trailer_youtube_id) : null;
    }
}
