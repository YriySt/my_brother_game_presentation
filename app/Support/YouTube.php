<?php

namespace App\Support;

use InvalidArgumentException;

/**
 * A YouTube video referenced by its 11-character id.
 */
final readonly class YouTube
{
    private const ID_PATTERN = '/^[A-Za-z0-9_-]{11}$/';

    public function __construct(public string $id)
    {
        if (! preg_match(self::ID_PATTERN, $id)) {
            throw new InvalidArgumentException("Invalid YouTube video id [{$id}].");
        }
    }

    /**
     * Extract the video id from a YouTube link in any common format
     * (watch, youtu.be, embed, shorts, live) or from a bare id.
     */
    public static function idFromUrl(string $input): ?string
    {
        $input = trim($input);

        if (preg_match(self::ID_PATTERN, $input)) {
            return $input;
        }

        if (! preg_match('#^https?://#i', $input)) {
            $input = 'https://'.$input;
        }

        $parts = parse_url($input);

        if ($parts === false || ! isset($parts['host'])) {
            return null;
        }

        $host = preg_replace('/^(www|m|music)\./', '', strtolower($parts['host']));
        $path = $parts['path'] ?? '';

        $candidate = match ($host) {
            'youtu.be' => explode('/', ltrim($path, '/'))[0],
            'youtube.com', 'youtube-nocookie.com' => self::idFromYoutubeComPath($path, $parts['query'] ?? ''),
            default => null,
        };

        return $candidate !== null && preg_match(self::ID_PATTERN, $candidate) ? $candidate : null;
    }

    private static function idFromYoutubeComPath(string $path, string $query): ?string
    {
        if ($path === '/watch') {
            parse_str($query, $params);

            return is_string($params['v'] ?? null) ? $params['v'] : null;
        }

        if (preg_match('#^/(?:embed|shorts|live|v)/([^/?]+)#', $path, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public function watchUrl(): string
    {
        return "https://www.youtube.com/watch?v={$this->id}";
    }

    /** Privacy-enhanced player: no cookies until the visitor presses play. */
    public function embedUrl(): string
    {
        return "https://www.youtube-nocookie.com/embed/{$this->id}?autoplay=1&rel=0";
    }

    public function thumbnailUrl(): string
    {
        return "https://i.ytimg.com/vi/{$this->id}/hqdefault.jpg";
    }
}
