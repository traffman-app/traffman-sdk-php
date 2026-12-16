<?php

declare(strict_types=1);

namespace Traffman\Sdk\Model;

use Traffman\Sdk\Internal\Data;

/**
 * Content item to show to the site visitor.
 */
final class TargetedContentItem extends ResponseModel
{
    /**
     * @internal Build the model with {@see self::fromArray()}: the constructor arguments may change
     *           in a minor version.
     */
    public function __construct(
        /** ID of the content redirect (used in the redirect URL and its signature). */
        public readonly string $id,
        public readonly string $language,
        /** Title of the content. Escape it before output. */
        public readonly string $title,
        /** Plain text of the content. Escape it before output. */
        public readonly string $content,
        /** Thumbnail of the content; null when the content has none (yet). */
        public readonly ?TargetedContentImage $image,
        /** @var array<mixed> All the fields of the response data, including the ones the SDK does not map. */
        public readonly array $raw = [],
    ) {
    }

    /**
     * @internal
     */
    public static function fromData(Data $data): static
    {
        $image = $data->nullableObject('image');

        return new static(
            $data->string('id'),
            $data->string('language'),
            $data->string('title'),
            $data->string('content'),
            $image !== null ? TargetedContentImage::fromData($image) : null,
            $data->all(),
        );
    }
}
