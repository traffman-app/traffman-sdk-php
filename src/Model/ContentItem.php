<?php

declare(strict_types=1);

namespace Traffman\Sdk\Model;

use DateTimeImmutable;
use DateTimeInterface;
use Traffman\Sdk\Exception\InvalidArgumentException;

/**
 * Content item (a post, an article, a page) pushed to the exchange.
 *
 * The API validates the item (see {@see PushResult::$failed}): the URL is an absolute HTTP(S) URL,
 * the title is required and 5–255 characters, the content is 128–4096 characters of plain text,
 * the update time is not later than an hour from now, the image (if any) is an absolute HTTP(S) URL.
 * Use {@see \Traffman\Sdk\Content\ContentNormalizer} to turn HTML into plain text of the allowed length.
 */
final class ContentItem
{
    public const ID_MAX_LENGTH = 36;
    public const TITLE_MAX_LENGTH = 255;
    public const CONTENT_MIN_LENGTH = 128;
    public const CONTENT_MAX_LENGTH = 4096;

    public function __construct(
        /** External ID of the item on the site (1–36 characters), e.g. the post ID. */
        public readonly string $id,
        /** Public URL of the item. */
        public readonly string $url,
        /** Language code of the content (ISO 639-1, e.g. `en`, `uk`). */
        public readonly string $language,
        /** Title of the item (5–255 characters). */
        public readonly string $title,
        /** Plain text of the content. */
        public readonly string $content,
        /** Time of the last change of the item. */
        public readonly DateTimeInterface $updatedAt = new DateTimeImmutable(),
        /**
         * Public URL of the featured image of the item (up to 2048 characters), shown by the content block.
         * A reduced size of the image is enough (e.g. 1024 pixels wide), as the block shows its thumbnail.
         * Without it, the API takes the image the page of the item shares on the social networks (`og:image`).
         */
        public readonly ?string $image = null,
    ) {
        if ($id === '' || strlen($id) > self::ID_MAX_LENGTH) {
            throw new InvalidArgumentException(
                sprintf('The content item ID must be 1-%d characters long.', self::ID_MAX_LENGTH),
            );
        }
    }

    /**
     * @return array{
     *     id: string,
     *     url: string,
     *     language: string,
     *     title: string,
     *     content: string,
     *     updatedAt: string,
     *     image: string|null,
     * }
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'url' => $this->url,
            'language' => $this->language,
            'title' => $this->title,
            'content' => $this->content,
            'updatedAt' => $this->updatedAt->format(DateTimeInterface::ATOM),
            'image' => $this->image,
        ];
    }
}
