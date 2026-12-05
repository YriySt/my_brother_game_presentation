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

#[Fillable([
    'title', 'tagline', 'genre', 'release_info', 'platforms', 'description',
    'requirements_minimum', 'requirements_recommended', 'trailer_youtube_id', 'links',
])]
class Game extends Model
{
    /** @use HasFactory<GameFactory> */
    use HasFactory, HasTranslations;

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'tagline' => 'array',
            'genre' => 'array',
            'release_info' => 'array',
            'platforms' => 'array',
            'description' => 'array',
            'requirements_minimum' => 'array',
            'requirements_recommended' => 'array',
            'links' => 'array',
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

    /** @return HasMany<Faq, $this> */
    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class)->ordered();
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

    /**
     * Names of the ticked platforms, in the order of config/site.php.
     *
     * @return list<string>
     */
    public function platformNames(): array
    {
        return array_values(array_intersect_key(config('site.platforms'), array_flip($this->platforms ?? [])));
    }

    /**
     * System requirements written as "Label: value" lines.
     * Lines without a colon are kept as notes (label is null).
     *
     * @param  'minimum'|'recommended'  $level
     * @return list<array{label: ?string, value: string}>
     */
    public function requirements(string $level, ?string $locale = null): array
    {
        $lines = preg_split('/\R/u', trim($this->translate("requirements_{$level}", $locale)));

        return array_values(array_filter(array_map(function (string $line) {
            $line = trim($line);

            if ($line === '') {
                return null;
            }

            [$label, $value] = str_contains($line, ':') ? array_map('trim', explode(':', $line, 2)) : [null, $line];

            return $label === '' || $value === '' ? ['label' => null, 'value' => $line] : ['label' => $label, 'value' => $value];
        }, $lines)));
    }

    public function hasRequirements(): bool
    {
        return $this->requirements('minimum') !== [] || $this->requirements('recommended') !== [];
    }

    /**
     * Filled links of one group from config/site.php.
     *
     * @param  'stores'|'community'  $group
     * @return array<string, array{label: string, url: string}>
     */
    public function linksIn(string $group): array
    {
        $result = [];

        foreach (config("site.links.{$group}") as $key => $label) {
            if (filled($url = $this->links[$key] ?? null)) {
                $result[$key] = ['label' => $label, 'url' => $url];
            }
        }

        return $result;
    }

    /** The main call to action: the first filled store page. */
    public function primaryStoreUrl(): ?string
    {
        return array_values($this->linksIn('stores'))[0]['url'] ?? null;
    }

    public function pressEmail(): ?string
    {
        $email = $this->links['press_email'] ?? null;

        return filled($email) ? $email : null;
    }
}
