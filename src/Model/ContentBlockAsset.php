<?php

declare(strict_types=1);

namespace Traffman\Sdk\Model;

use Traffman\Sdk\Internal\Data;

/**
 * File of the content blocks which the site serves itself.
 */
final class ContentBlockAsset extends ResponseModel
{
    /**
     * @internal Build the model with {@see self::fromArray()}: the constructor arguments may change
     *           in a minor version.
     */
    public function __construct(
        /**
         * What the file is: one of {@see \Traffman\Sdk\Enum\ContentBlockAssetType}, or a type of a later API version,
         * which the site skips.
         */
        public readonly string $type,
        /** Content of the file, served as is. */
        public readonly string $content,
        /**
         * Hash of the file source: the same while the source is the same, even though the script is obfuscated anew
         * on every request. Use it as the version of the file in its URL, so the browser does not keep an old one.
         */
        public readonly string $hash,
        /** @var array<mixed> All the fields of the response data, including the ones the SDK does not map. */
        public readonly array $raw = [],
    ) {
    }

    /**
     * @internal
     */
    public static function fromData(Data $data): static
    {
        return new static(
            $data->string('type'),
            $data->string('content'),
            $data->string('hash'),
            $data->all(),
        );
    }
}
