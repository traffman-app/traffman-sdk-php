<?php

declare(strict_types=1);

namespace Traffman\Sdk\Model;

use Traffman\Sdk\Internal\Data;

/**
 * Thumbnail of the content item to show to the site visitor.
 */
final class TargetedContentImage
{
    /**
     * @internal Build the model with {@see self::fromArray()}: the constructor arguments may change
     *           in a minor version.
     */
    public function __construct(
        /** Public URL of the thumbnail on the Traffman media host. Escape it before output. */
        public readonly string $url,
        /** Width of the thumbnail in pixels: with the height, the place of the image is reserved before it loads. */
        public readonly int $width,
        /** Height of the thumbnail in pixels. */
        public readonly int $height,
        /** @var array<mixed> All the fields of the response data, including the ones the SDK does not map. */
        public readonly array $raw = [],
    ) {
    }

    /**
     * @param array<mixed> $data Decoded API response.
     */
    public static function fromArray(array $data): self
    {
        return self::fromData(new Data($data));
    }

    /**
     * @internal
     */
    public static function fromData(Data $data): self
    {
        return new self(
            $data->string('url'),
            $data->int('width'),
            $data->int('height'),
            $data->all(),
        );
    }
}
