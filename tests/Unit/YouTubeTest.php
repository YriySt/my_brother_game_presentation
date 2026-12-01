<?php

namespace Tests\Unit;

use App\Support\YouTube;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class YouTubeTest extends TestCase
{
    public static function validLinks(): array
    {
        return [
            'watch' => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ'],
            'watch with extra params' => ['https://www.youtube.com/watch?feature=share&v=dQw4w9WgXcQ&t=42'],
            'mobile' => ['https://m.youtube.com/watch?v=dQw4w9WgXcQ'],
            'short link' => ['https://youtu.be/dQw4w9WgXcQ?si=abc'],
            'without scheme' => ['youtu.be/dQw4w9WgXcQ'],
            'embed' => ['https://www.youtube.com/embed/dQw4w9WgXcQ'],
            'privacy embed' => ['https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ'],
            'shorts' => ['https://youtube.com/shorts/dQw4w9WgXcQ'],
            'live' => ['https://www.youtube.com/live/dQw4w9WgXcQ'],
            'bare id' => ['dQw4w9WgXcQ'],
            'surrounding spaces' => ['  https://youtu.be/dQw4w9WgXcQ  '],
        ];
    }

    public static function invalidLinks(): array
    {
        return [
            'other site' => ['https://vimeo.com/123456789'],
            'look-alike domain' => ['https://youtube.com.evil.example/watch?v=dQw4w9WgXcQ'],
            'channel page' => ['https://www.youtube.com/@somechannel'],
            'id too short' => ['https://youtu.be/abc'],
            'id with bad characters' => ['https://www.youtube.com/watch?v=dQw4w9WgXc!'],
            'empty' => [''],
            'text' => ['not a link'],
        ];
    }

    #[DataProvider('validLinks')]
    public function test_it_extracts_the_video_id(string $link): void
    {
        $this->assertSame('dQw4w9WgXcQ', YouTube::idFromUrl($link));
    }

    #[DataProvider('invalidLinks')]
    public function test_it_rejects_other_links(string $link): void
    {
        $this->assertNull(YouTube::idFromUrl($link));
    }

    public function test_it_builds_player_urls(): void
    {
        $video = new YouTube('dQw4w9WgXcQ');

        $this->assertSame('https://www.youtube.com/watch?v=dQw4w9WgXcQ', $video->watchUrl());
        $this->assertStringStartsWith('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', $video->embedUrl());
    }

    public function test_it_refuses_an_invalid_id(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new YouTube('"><script>');
    }
}
