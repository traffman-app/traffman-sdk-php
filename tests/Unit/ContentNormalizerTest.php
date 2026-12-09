<?php

declare(strict_types=1);

namespace Traffman\Sdk\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Traffman\Sdk\Content\ContentNormalizer;

final class ContentNormalizerTest extends TestCase
{
    public function testNormalize(): void
    {
        $html = "<h1>Title</h1><p>First&nbsp;line &amp; more</p>\n\n<script>alert(1)</script><p>Second</p>"
            . "<style>p{}</style>Привіт\xB1";

        self::assertSame(
            'Title First line & more Second Привіт?',
            (new ContentNormalizer())->normalize($html),
        );
    }

    #[DataProvider('wordsSeparatedByBlockTags')]
    public function testSeparatesWordsByBlockTags(string $html, string $expectedText): void
    {
        self::assertSame($expectedText, (new ContentNormalizer())->normalize($html));
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function wordsSeparatedByBlockTags(): array
    {
        return [
            'the opening block tag:' => [
                '<span>gioyous.it arcade</span><h1>Lunar Putt</h1>Line up a putt.',
                'gioyous.it arcade Lunar Putt Line up a putt.',
            ],
            'the list and its items:' => [
                'Features:<ul><li>3D</li><li>Free</li></ul>Play now',
                'Features: 3D Free Play now',
            ],
            'the quote, the figure and the line:' => [
                '<blockquote>Quote</blockquote>Text<figure><img src="a.png"><figcaption>Caption</figcaption></figure>'
                    . 'More<hr>End',
                'Quote Text Caption More End',
            ],
            'the sections of the page:' => [
                '<header>Header</header><article><section>Section</section></article><footer>Footer</footer>',
                'Header Section Footer',
            ],
            'the inline tags keep the word whole:' => [
                '<p><span class="dropcap">L</span>orem <b>ip</b>sum <a href="#">dolor</a></p>',
                'Lorem ipsum dolor',
            ],
        ];
    }

    public function testTruncatesByCharacters(): void
    {
        $normalizer = new ContentNormalizer();

        self::assertSame('Приві', $normalizer->normalize('Привіт світ', 5));
        self::assertSame(255, mb_strlen($normalizer->normalizeTitle(str_repeat('я', 300))));
        self::assertFalse($normalizer->isContentLongEnough('short'));
        self::assertTrue($normalizer->isContentLongEnough(str_repeat('a', 128)));
    }
}
