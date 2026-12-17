<?php

declare(strict_types=1);

namespace Traffman\Sdk\Model;

use Traffman\Sdk\Enum\ContentBlockAssetType;
use Traffman\Sdk\Internal\Data;

/**
 * Script and styles of the content blocks, which the site stores and serves itself.
 */
final class ContentBlockAssets extends ResponseModel
{
    /**
     * @internal Build the model with {@see self::fromArray()}: the constructor arguments may change
     *           in a minor version.
     */
    public function __construct(
        /** @var list<ContentBlockAsset> The files, in the order of their inclusion. */
        public readonly array $assets,
        /**
         * ETag of the files: pass it to {@see \Traffman\Sdk\Resource\ClientResourceInterface::contentBlockAssets()}
         * next time to get them only when they have changed.
         */
        public readonly ?string $etag = null,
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
            $data->mapList('assets', ContentBlockAsset::fromData(...)),
            null,
            $data->all(),
        );
    }

    /**
     * The first file of the type, or null when there is none.
     */
    public function get(ContentBlockAssetType|string $type): ?ContentBlockAsset
    {
        $type = $type instanceof ContentBlockAssetType ? $type->value : $type;

        foreach ($this->assets as $asset) {
            if ($asset->type === $type) {
                return $asset;
            }
        }

        return null;
    }

    /**
     * @internal The ETag comes with the headers of the response, not with its data.
     */
    public function withEtag(?string $etag): static
    {
        return new static($this->assets, $etag, $this->raw);
    }
}
